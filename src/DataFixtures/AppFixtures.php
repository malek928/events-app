<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Event;
use App\Entity\TicketType;
use App\Entity\Venue;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [];
        foreach (['Music', 'Tech', 'Sport', 'Culture'] as $name) {
            $categories[$name] = (new Category())->setName($name);
            $manager->persist($categories[$name]);
        }

        $venues = [];
        foreach ([
            'Tunis' => ['Cité de la Culture', 'Avenue Mohamed V', 1800],
            'Carthage' => ['Amphitheatre of Carthage', 'Carthage', 7500],
            'Sousse' => ['Sousse Congress Hall', 'Boulevard 14 Janvier', 600],
            'Sfax' => ['Sfax Sports Hall', 'Route de l\'Aeroport', 2000],
        ] as $city => [$name, $address, $capacity]) {
            $venues[$city] = (new Venue())->setName($name)->setAddress($address)->setCity($city)->setCapacity($capacity);
            $manager->persist($venues[$city]);
        }

        // title, description, days from today, category, city, standard price, VIP price
        foreach ([
            ['Carthage Summer Concert', 'An open-air evening of live music.', 30, 'Music', 'Carthage', '40.00', '90.00'],
            ['Cybersecurity Day', 'Talks and workshops on securing networks and web apps.', 15, 'Tech', 'Tunis', '20.00', '50.00'],
            ['Web Developers Meetup', 'PHP, Symfony and JavaScript sessions.', 45, 'Tech', 'Sousse', '10.00', '25.00'],
            ['Handball Cup Night', 'A friendly tournament between local teams.', 21, 'Sport', 'Sfax', '8.00', '20.00'],
            ['Theatre Festival', 'Plays from young Tunisian companies.', 60, 'Culture', 'Tunis', '15.00', '35.00'],
        ] as [$title, $description, $days, $category, $city, $price, $vipPrice]) {
            $event = (new Event())
                ->setTitle($title)
                ->setDescription($description)
                ->setStartsAt(new \DateTimeImmutable("+$days days 19:00"))
                ->setCategory($categories[$category])
                ->setVenue($venues[$city]);
            $manager->persist($event);

            foreach ([['Standard', $price, 200], ['VIP', $vipPrice, 30]] as [$name, $amount, $stock]) {
                $manager->persist((new TicketType())->setName($name)->setPrice($amount)->setStock($stock)->setEvent($event));
            }
        }

        $manager->flush();
    }
}
