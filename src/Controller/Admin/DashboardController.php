<?php

namespace App\Controller\Admin;

use App\Repository\BookingRepository;
use App\Repository\EventRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(EventRepository $events, BookingRepository $bookings, UserRepository $users): Response
    {
        // TODO Member 3: more statistics (revenue, bookings per event, chart)
        return $this->render('admin/dashboard.html.twig', [
            'stats' => [
                'Events' => $events->count([]),
                'Bookings' => $bookings->count([]),
                'Users' => $users->count([]),
            ],
        ]);
    }
}
