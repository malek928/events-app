<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\ClientType;
use App\Repository\BookingRepository;
use App\Repository\ReviewRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/user')]
final class UserController extends AbstractController
{
    #[Route(name: 'app_admin_user_index', methods: ['GET'])]
    public function index(UserRepository $users): Response
    {
        $clients = array_filter($users->findAll(), fn (User $u) => !in_array('ROLE_ADMIN', $u->getRoles(), true));

        return $this->render('admin/user/index.html.twig', ['clients' => $clients]);
    }

    #[Route('/{id}', name: 'app_admin_user_show', methods: ['GET'])]
    public function show(User $user, BookingRepository $bookings): Response
    {
        $this->denyAdminAccount($user);

        return $this->render('admin/user/show.html.twig', [
            'client' => $user,
            'bookings' => $bookings->findBy(['user' => $user], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, EntityManagerInterface $em): Response
    {
        $this->denyAdminAccount($user);
        $form = $this->createForm(ClientType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Client updated.');

            return $this->redirectToRoute('app_admin_user_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/user/edit.html.twig', ['client' => $user, 'form' => $form]);
    }

    #[Route('/{id}', name: 'app_admin_user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, EntityManagerInterface $em, BookingRepository $bookings, ReviewRepository $reviews): Response
    {
        $this->denyAdminAccount($user);

        if ($this->isCsrfTokenValid('delete'.$user->getId(), $request->getPayload()->getString('_token'))) {
            if ($bookings->count(['user' => $user]) > 0 || $reviews->count(['user' => $user]) > 0) {
                $this->addFlash('danger', 'This client has bookings or reviews and cannot be deleted.');
            } else {
                $em->remove($user);
                $em->flush();
                $this->addFlash('success', 'Client deleted.');
            }
        }

        return $this->redirectToRoute('app_admin_user_index', [], Response::HTTP_SEE_OTHER);
    }

    private function denyAdminAccount(User $user): void
    {
        if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            throw $this->createNotFoundException();
        }
    }
}
