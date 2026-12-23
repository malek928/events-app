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
        $cat1 = new Category();
        $cat1->setName('Music');
        $manager->persist($cat1);

        $cat2 = new Category();
        $cat2->setName('Tech');
        $manager->persist($cat2);

        $venue1 = new Venue();
        $venue1->setName('Arena Paris');
        $venue1->setAddress('12 Boulevard Saint-Michel');
        $venue1->setCity('Paris');
        $venue1->setCapacity(5000);
        $manager->persist($venue1);

        $venue2 = new Venue();
        $venue2->setName('Tech Hub');
        $venue2->setAddress('45 Silicon Way');
        $venue2->setCity('Lyon');
        $venue2->setCapacity(300);
        $manager->persist($venue2);

        $event1 = new Event();
        $event1->setTitle('Summer Rock Festival');
        $event1->setDescription('An amazing outdoor rock concert featuring top bands from around the world.');
        $event1->setStartsAt(new \DateTimeImmutable('+10 days'));
        $event1->setCategory($cat1);
        $event1->setVenue($venue1);
        $manager->persist($event1);

        $ticket1 = new TicketType();
        $ticket1->setName('Standard Pass');
        $ticket1->setPrice('45.00');
        $ticket1->setStock(200);
        $ticket1->setEvent($event1);
        $manager->persist($ticket1);

        $event2 = new Event();
        $event2->setTitle('Symfony & PHP Conference');
        $event2->setDescription('Learn the latest and greatest features in Symfony and modern PHP development.');
        $event2->setStartsAt(new \DateTimeImmutable('+20 days'));
        $event2->setCategory($cat2);
        $event2->setVenue($venue2);
        $manager->persist($event2);

        $ticket2 = new TicketType();
        $ticket2->setName('Developer Ticket');
        $ticket2->setPrice('120.00');
        $ticket2->setStock(100);
        $ticket2->setEvent($event2);
        $manager->persist($ticket2);

        $manager->flush();
    }
}
