<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\Review;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ReviewController extends AbstractController
{
    // Displayed inside the event page
    public function list(Event $event, ReviewRepository $reviews): Response
    {
        return $this->render('event/_reviews.html.twig', [
            'event' => $event,
            'reviews' => $reviews->findBy(['event' => $event], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/event/{id}/review', name: 'app_review_add', methods: ['POST'])]
    public function add(Event $event, Request $request, ReviewRepository $reviews, ValidatorInterface $validator, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        if (!$this->isCsrfTokenValid('review'.$event->getId(), $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $review = (new Review())
            ->setEvent($event)
            ->setUser($this->getUser())
            ->setRating((int) $request->getPayload()->getString('rating'))
            ->setComment(trim($request->getPayload()->getString('comment')));

        if ($reviews->findOneBy(['event' => $event, 'user' => $this->getUser()])) {
            $this->addFlash('danger', 'You already reviewed this event.');
        } elseif (count($validator->validate($review)) > 0) {
            $this->addFlash('danger', 'Choose a rating from 1 to 5 and write a comment (max 1000 characters).');
        } else {
            $em->persist($review);
            $em->flush();
            $this->addFlash('success', 'Thank you for your review.');
        }

        return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
    }
}