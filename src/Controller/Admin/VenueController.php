<?php

namespace App\Controller\Admin;

use App\Entity\Venue;
use App\Form\VenueType;
use App\Repository\VenueRepository;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/venue')]
final class VenueController extends AbstractController
{
    #[Route(name: 'app_admin_venue_index', methods: ['GET'])]
    public function index(VenueRepository $venueRepository): Response
    {
        return $this->render('admin/venue/index.html.twig', [
            'venues' => $venueRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_venue_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $venue = new Venue();
        $form = $this->createForm(VenueType::class, $venue);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($venue);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_venue_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/venue/new.html.twig', [
            'venue' => $venue,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_venue_show', methods: ['GET'])]
    public function show(Venue $venue): Response
    {
        return $this->render('admin/venue/show.html.twig', [
            'venue' => $venue,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_venue_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Venue $venue, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(VenueType::class, $venue);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_venue_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/venue/edit.html.twig', [
            'venue' => $venue,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_venue_delete', methods: ['POST'])]
    public function delete(Request $request, Venue $venue, EntityManagerInterface $entityManager, EventRepository $events): Response
    {
        if ($this->isCsrfTokenValid('delete'.$venue->getId(), $request->getPayload()->getString('_token'))) {
            if ($events->count(['venue' => $venue]) > 0) {
                $this->addFlash('danger', 'This item is in use and cannot be deleted.');
            } else {
                $entityManager->remove($venue);
                $entityManager->flush();
            }
        }

        return $this->redirectToRoute('app_admin_venue_index', [], Response::HTTP_SEE_OTHER);
    }
}
