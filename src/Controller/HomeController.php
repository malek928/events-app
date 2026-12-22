<?php

namespace App\Controller;

use App\Repository\EventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EventRepository $events): Response
    {
        // TODO Member 2: search and filters (title, category, city, date)
        return $this->render('home/index.html.twig', [
            'events' => $events->findBy([], ['startsAt' => 'ASC']),
        ]);
    }
}
