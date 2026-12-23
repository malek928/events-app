<?php

namespace App\Controller;

use App\Entity\Event;
use App\Repository\TicketTypeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EventController extends AbstractController
{
    #[Route('/event/{id}', name: 'app_event_show', methods: ['GET'])]
    public function show(Event $event, TicketTypeRepository $ticketTypeRepository): Response
    {
        $ticketTypes = $ticketTypeRepository->findBy(['event' => $event]);

        return $this->render('event/show.html.twig', [
            'event' => $event,
            'ticket_types' => $ticketTypes,
        ]);
    }
}
