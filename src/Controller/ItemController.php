<?php

namespace App\Controller;

use App\Entity\Item;
use App\Repository\ItemRepository;
use App\Repository\WarehouseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ItemController extends AbstractController
{
    #[Route('/items', name: 'item_index', methods: ['GET'])]
    public function index(ItemRepository $itemRepository): Response
    {
        return $this->render('item/index.html.twig', [
            'items' => $itemRepository->findAll(),
        ]);
    }

    #[Route('/items/new', name: 'item_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        WarehouseRepository $warehouseRepository,
    ): Response {
        $error = null;

        if ($request->isMethod('POST')) {
            $name = trim($request->request->getString('name'));
            $description = trim($request->request->getString('description'));
            $price = trim($request->request->getString('price'));
            $weight = (float) $request->request->getString('weight');
            $warehouseId = $request->request->getInt('warehouse_id');

            $warehouse = $warehouseRepository->find($warehouseId);
            $isPriceValid = is_numeric($price) && (float) $price > 0;

            if ($name === '' || $description === '' || !$isPriceValid || $weight <= 0) {
                $error = 'Заполните все поля корректно.';
            } elseif ($warehouse === null) {
                $error = 'Выберите существующий склад.';
            } else {
                $item = new Item();
                $item->setName($name);
                $item->setDescription($description);
                $item->setPrice($price);
                $item->setWeight($weight);
                $item->setWarehouse($warehouse);

                $entityManager->persist($item);
                $entityManager->flush();

                return $this->redirectToRoute('item_index');
            }
        }

        return $this->render('item/new.html.twig', [
            'warehouses' => $warehouseRepository->findAll(),
            'error' => $error,
        ]);
    }
}
