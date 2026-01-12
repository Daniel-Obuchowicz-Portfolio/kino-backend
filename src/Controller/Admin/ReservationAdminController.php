<?php

namespace App\Controller\Admin;

use App\Repository\ReservationRepository;

use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\HttpFoundation\JsonResponse;

use Symfony\Component\HttpFoundation\Response;

use Symfony\Component\Routing\Annotation\Route;

use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route("/api/admin/reservations", name: "api_admin_reservations_")]
#[IsGranted("ROLE_ADMIN")]
class ReservationAdminController extends AbstractController
{
    #[Route("", name: "list", methods: ["GET"])]
    public function list(ReservationRepository $repository): JsonResponse
    {
        $reservations = $repository->findAll();

        $data = array_map(function ($reservation) {
            return [
                "id" => $reservation->getId(),

                "seat" => [
                    "id" => $reservation->getSeat()->getId(),

                    "row" => $reservation->getSeat()->getRowNumber(),

                    "number" => $reservation->getSeat()->getSeatNumber(),

                    "cinemaHallId" => $reservation
                        ->getSeat()
                        ->getCinemaHall()
                        ->getId(),

                    "cinemaHallName" => $reservation
                        ->getSeat()
                        ->getCinemaHall()
                        ->getName(),
                ],

                "customerName" => $reservation->getCustomerName(),

                "customerEmail" => $reservation->getCustomerEmail(),

                "createdAt" => $reservation
                    ->getCreatedAt()
                    ->format("Y-m-d H:i:s"),
            ];
        }, $reservations);

        return $this->json($data);
    }

    #[Route("/{id}", name: "delete", methods: ["DELETE"])]
    public function delete(
        int $id,

        ReservationRepository $repository,

        EntityManagerInterface $entityManager
    ): JsonResponse {
        $reservation = $repository->find($id);

        if (!$reservation) {
            return $this->json(
                ["error" => "Reservation not found"],
                Response::HTTP_NOT_FOUND
            );
        }

        $entityManager->remove($reservation);

        $entityManager->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
