<?php

namespace App\Controller;

use App\Entity\Booking;
use App\Repository\TicketTypeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cart')]
final class CartController extends AbstractController
{
    #[Route('', name: 'app_cart', methods: ['GET'])]
    public function index(Request $request, TicketTypeRepository $tickets): Response
    {
        $items = [];
        $total = 0;
        foreach ($request->getSession()->get('cart', []) as $id => $quantity) {
            $ticket = $tickets->find($id);
            if (!$ticket) {
                continue;
            }
            $items[] = ['ticket' => $ticket, 'quantity' => $quantity];
            $total += $ticket->getPrice() * $quantity;
        }

        return $this->render('cart/index.html.twig', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    #[Route('/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(int $id, Request $request, TicketTypeRepository $tickets): Response
    {
        $this->checkToken($request);
        $ticket = $tickets->find($id) ?? throw $this->createNotFoundException();

        $cart = $request->getSession()->get('cart', []);
        $quantity = ($cart[$id] ?? 0) + max(1, $request->getPayload()->getInt('quantity', 1));

        if ($ticket->getEvent()->getStartsAt() < new \DateTimeImmutable()) {
            $this->addFlash('danger', 'This event is over.');
        } elseif ($quantity > 10 || $quantity > $ticket->getStock()) {
            $this->addFlash('danger', 'Not enough stock, or more than 10 tickets.');
        } else {
            $cart[$id] = $quantity;
            $request->getSession()->set('cart', $cart);
            $this->addFlash('success', 'Added to cart.');
        }

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/remove/{id}', name: 'app_cart_remove', methods: ['POST'])]
    public function remove(int $id, Request $request): Response
    {
        $this->checkToken($request);
        $cart = $request->getSession()->get('cart', []);
        unset($cart[$id]);
        $request->getSession()->set('cart', $cart);

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/confirm', name: 'app_cart_confirm', methods: ['POST'])]
    public function confirm(Request $request, TicketTypeRepository $tickets, EntityManagerInterface $em): Response
    {
        $this->checkToken($request);
        $cart = $request->getSession()->get('cart', []);
        if (!$cart) {
            return $this->redirectToRoute('app_cart');
        }

        foreach (array_keys($cart) as $id) {
            $ticket = $tickets->find($id);
            if (!$ticket || $ticket->getEvent()->getStartsAt() < new \DateTimeImmutable()) {
                unset($cart[$id]);
                $request->getSession()->set('cart', $cart);
                $this->addFlash('danger', 'An event is over or a ticket was removed. Please check your cart.');

                return $this->redirectToRoute('app_cart');
            }
        }

        $connection = $em->getConnection();
        $connection->beginTransaction();

        foreach ($cart as $id => $quantity) {
            // Lowers the stock only if enough is left
            $updated = $em->createQuery(
                'UPDATE App\Entity\TicketType t SET t.stock = t.stock - :q WHERE t.id = :id AND t.stock >= :q'
            )->setParameter('q', $quantity)->setParameter('id', $id)->execute();

            if (!$updated) {
                $connection->rollBack();
                $this->addFlash('danger', 'A ticket is no longer available. Please check your cart.');

                return $this->redirectToRoute('app_cart');
            }

            $booking = (new Booking())
                ->setUser($this->getUser())
                ->setTicketType($tickets->find($id))
                ->setQuantity($quantity);
            $em->persist($booking);
        }

        $em->flush();
        $connection->commit();
        $request->getSession()->remove('cart');
        $this->addFlash('success', 'Booking saved.');

        return $this->redirectToRoute('app_account');
    }

    private function checkToken(Request $request): void
    {
        if (!$this->isCsrfTokenValid('cart', $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
    }
}