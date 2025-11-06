<?php

namespace App\Controller;

use App\Repository\CarInventoryRepository;
use App\Repository\BookingRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(
        CarInventoryRepository $carRepository,
        BookingRepository $bookingRepository,
        UserRepository $userRepository
    ): Response
    {
        // Get statistics for the dashboard
        $totalCars = $carRepository->count([]);
        $activeBookings = $bookingRepository->count([]);
        $totalUsers = $userRepository->count([]);
        
        // Calculate revenue (placeholder for now - you can implement this later)
        $revenue = 0;
        
        return $this->render('admin/index.html.twig', [
            'controller_name' => 'AdminController',
            'totalCars' => $totalCars,
            'activeBookings' => $activeBookings,
            'totalUsers' => $totalUsers,
            'revenue' => number_format($revenue, 2),
        ]);
    }
}
