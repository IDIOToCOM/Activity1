<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SubmitBookingController extends AbstractController
{
    #[Route('/submit/booking', name: 'app_submit_booking')]
    public function index(): Response
    {
        return $this->render('submit_booking/index.html.twig', [
            'controller_name' => 'SubmitBookingController',
        ]);
    }
}
