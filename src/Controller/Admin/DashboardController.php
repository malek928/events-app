<?php

namespace App\Controller\Admin;

use App\Repository\BookingRepository;
use App\Repository\EventRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(EventRepository $events, BookingRepository $bookings, UserRepository $users, EntityManagerInterface $em): Response
    {
        // Cancelled bookings are not counted
        $revenue = $em->createQuery(
            "SELECT SUM(b.quantity * t.price) FROM App\Entity\Booking b
             JOIN b.ticketType t WHERE b.status != 'cancelled'"
        )->getSingleScalarResult();

        $perEvent = $em->createQuery(
            "SELECT e.title AS title, COUNT(b.id) AS total FROM App\Entity\Booking b
             JOIN b.ticketType t JOIN t.event e
             WHERE b.status != 'cancelled'
             GROUP BY e.id, e.title"
        )->getArrayResult();

        return $this->render('admin/dashboard.html.twig', [
            'stats' => [
                'Events' => $events->count([]),
                'Bookings' => $bookings->count([]),
                'Users' => $users->count([]),
                'Revenue' => number_format((float) $revenue, 2),
            ],
            'labels' => array_column($perEvent, 'title'),
            'totals' => array_column($perEvent, 'total'),
        ]);
    }
}