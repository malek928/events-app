<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\EventRepository;
use App\Repository\VenueRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request, EventRepository $eventRepository, CategoryRepository $categoryRepository, VenueRepository $venueRepository): Response
    {
        $q = $request->query->get('q');
        $categoryId = $request->query->get('category');
        $city = $request->query->get('city');

        $events = $eventRepository->search($q, $categoryId ? (int)$categoryId : null, $city);

        return $this->render('home/index.html.twig', [
            'events' => $events,
            'categories' => $categoryRepository->findAll(),
            'cities' => $venueRepository->findDistinctCities(),
            'current_q' => $q,
            'current_category' => $categoryId,
            'current_city' => $city,
        ]);
    }
}
