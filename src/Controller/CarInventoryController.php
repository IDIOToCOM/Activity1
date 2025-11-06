<?php

namespace App\Controller;

use App\Entity\CarInventory;
use App\Form\CarInventoryType;
use App\Repository\CarInventoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/car/inventory')]
final class CarInventoryController extends AbstractController
{
    #[Route(name: 'app_car_inventory_index', methods: ['GET'])]
    public function index(CarInventoryRepository $carInventoryRepository): Response
    {
        return $this->render('car_inventory/index.html.twig', [
            'car_inventories' => $carInventoryRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_car_inventory_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $carInventory = new CarInventory();
        $form = $this->createForm(CarInventoryType::class, $carInventory);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($carInventory);
            $entityManager->flush();

            return $this->redirectToRoute('app_car_inventory_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('car_inventory/new.html.twig', [
            'car_inventory' => $carInventory,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_car_inventory_show', methods: ['GET'])]
    public function show(CarInventory $carInventory): Response
    {
        return $this->render('car_inventory/show.html.twig', [
            'car_inventory' => $carInventory,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_car_inventory_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, CarInventory $carInventory, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CarInventoryType::class, $carInventory);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_car_inventory_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('car_inventory/edit.html.twig', [
            'car_inventory' => $carInventory,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_car_inventory_delete', methods: ['POST'])]
    public function delete(Request $request, CarInventory $carInventory, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$carInventory->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($carInventory);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_car_inventory_index', [], Response::HTTP_SEE_OTHER);
    }


    
}
