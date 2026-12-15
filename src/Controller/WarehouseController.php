<?php

namespace App\Controller;

use App\Entity\Warehouse;
use App\Repository\WarehouseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WarehouseController extends AbstractController
{
    #[Route('/warehouses', name: 'warehouse_index', methods: ['GET'])]
    public function index(WarehouseRepository $warehouseRepository): Response
    {
        return $this->render('warehouse/index.html.twig', [
            'warehouses' => $warehouseRepository->findAll(),
        ]);
    }

    #[Route('/warehouses/new', name: 'warehouse_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $error = null;

        if ($request->isMethod('POST')) {
            $name = trim($request->request->getString('name'));
            $address = trim($request->request->getString('address'));

            if ($name === '' || $address === '') {
                $error = 'Заполните название и адрес склада.';
            } else {
                $warehouse = new Warehouse();
                $warehouse->setName($name);
                $warehouse->setAddress($address);

                $entityManager->persist($warehouse);
                $entityManager->flush();

                return $this->redirectToRoute('warehouse_index');
            }
        }

        return $this->render('warehouse/new.html.twig', [
            'error' => $error,
        ]);
    }
}
