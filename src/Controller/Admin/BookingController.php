<?php

namespace App\Controller\Admin;

use App\Entity\Booking;
use App\Entity\TicketType;
use App\Form\BookingType;
use App\Repository\BookingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/booking')]
final class BookingController extends AbstractController
{
    #[Route(name: 'app_admin_booking_index', methods: ['GET'])]
    public function index(BookingRepository $bookingRepository): Response
    {
        return $this->render('admin/booking/index.html.twig', [
            'bookings' => $bookingRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_booking_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $booking = new Booking();
        $form = $this->createForm(BookingType::class, $booking);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $this->moveStock(null, 0, $booking)) {
            $entityManager->persist($booking);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_booking_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/booking/new.html.twig', [
            'booking' => $booking,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_booking_show', methods: ['GET'])]
    public function show(Booking $booking): Response
    {
        return $this->render('admin/booking/show.html.twig', [
            'booking' => $booking,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_booking_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Booking $booking, EntityManagerInterface $entityManager): Response
    {
        $oldTicket = $booking->getTicketType();
        $oldHeld = $this->held($booking);
        $form = $this->createForm(BookingType::class, $booking);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $this->moveStock($oldTicket, $oldHeld, $booking)) {
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_booking_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/booking/edit.html.twig', [
            'booking' => $booking,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_booking_delete', methods: ['POST'])]
    public function delete(Request $request, Booking $booking, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$booking->getId(), $request->getPayload()->getString('_token'))) {
            $ticket = $booking->getTicketType();
            $ticket->setStock($ticket->getStock() + $this->held($booking));
            $entityManager->remove($booking);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_admin_booking_index', [], Response::HTTP_SEE_OTHER);
    }

    // Tickets a booking takes out of stock (none once cancelled)
    private function held(Booking $booking): int
    {
        return $booking->getStatus() === 'cancelled' ? 0 : $booking->getQuantity();
    }

    // Gives back the old tickets, then takes the new ones
    private function moveStock(?TicketType $oldTicket, int $oldHeld, Booking $booking): bool
    {
        $ticket = $booking->getTicketType();
        $new = $this->held($booking);
        $available = $ticket->getStock() + ($ticket === $oldTicket ? $oldHeld : 0);

        if ($new > $available) {
            $this->addFlash('danger', 'Not enough tickets in stock. Nothing was saved.');

            return false;
        }

        $oldTicket?->setStock($oldTicket->getStock() + $oldHeld);
        $ticket->setStock($ticket->getStock() - $new);

        return true;
    }
}
