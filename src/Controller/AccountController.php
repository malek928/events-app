<?php

namespace App\Controller;

use App\Repository\BookingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AccountController extends AbstractController
{
    #[Route('/account', name: 'app_account')]
    public function index(BookingRepository $bookings): Response
    {
        return $this->render('account/index.html.twig', [
            // only the logged-in user's bookings
            'bookings' => $bookings->findBy(['user' => $this->getUser()], ['createdAt' => 'DESC']),
        ]);
    }
}
