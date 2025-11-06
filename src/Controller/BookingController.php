<?php

namespace App\Controller;

use App\Entity\Booking;
use App\Form\BookingType;
use App\Repository\BookingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/booking')]
final class BookingController extends AbstractController
{
    #[Route(name: 'app_booking_index', methods: ['GET'])]
    public function index(BookingRepository $bookingRepository): Response
    {
        return $this->render('booking/index.html.twig', [
            'bookings' => $bookingRepository->findAll(),
        ]);
    }

    #[Route('/{id}', name: 'app_booking_show', methods: ['GET'])]
    public function show(Booking $booking): Response
    {
        return $this->render('booking/show.html.twig', [
            'booking' => $booking,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_booking_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Booking $booking, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(BookingType::class, $booking);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_booking_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('booking/edit.html.twig', [
            'booking' => $booking,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_booking_delete', methods: ['POST'])]
    public function delete(Request $request, Booking $booking, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$booking->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($booking);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_booking_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/booking/save', name: 'save_booking', methods: ['POST'])]
    public function saveBooking(Request $request, EntityManagerInterface $em): Response
    {
        $pickupLocation = $request->request->get('pickupLocation');
        $dropoffLocation = $request->request->get('dropoffLocation');
        $pickupDate = $request->request->get('pickupDate');
        $returnDate = $request->request->get('returnDate');
        $pickupTime = $request->request->get('pickupTime');
        $returnTime = $request->request->get('returnTime');

        $errors = [];
        $old = $request->request->all(); // store old input values

        $now = new \DateTime();
        $pickupDateTime = new \DateTime($pickupDate.' '.$pickupTime);
        $returnDateTime = new \DateTime($returnDate.' '.$returnTime);

        // Check if pickup is in the past
        if ($pickupDateTime < $now) {
            $errors['pickup'] = 'Pickup date/time cannot be in the past.';
        }

        // Check if return is before pickup
        if ($returnDateTime < $pickupDateTime) {
            $errors['return'] = 'Return date/time cannot be before pickup date/time.';
        }

        if (!empty($errors)) {
            // Render the form again with errors and old input
            return $this->render('submit_booking/index.html.twig', [
                'errors' => $errors,
                'old' => $old,
            ]);
        }

        // Save booking if no errors
        $booking = new Booking();
        $booking->setPickupLocation($pickupLocation);
        $booking->setDropoffLocation($dropoffLocation);
        $booking->setPickupDate($pickupDateTime);
        $booking->setReturnDate($returnDateTime);
        $booking->setPickupTime(\DateTime::createFromFormat('H:i', $pickupTime) ?: \DateTime::createFromFormat('h:i A', $pickupTime));
        $booking->setReturnTime(\DateTime::createFromFormat('H:i', $returnTime) ?: \DateTime::createFromFormat('h:i A', $returnTime));


        $em->persist($booking);
        $em->flush();

        // Redirect after successful booking
        return $this->redirectToRoute('app_submit_booking');
    }

}
