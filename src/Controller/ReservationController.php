<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use App\Repository\SeatRepository;
use App\Service\ReservationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api', name: 'api_')]
class ReservationController extends AbstractController
{
    #[Route('/reservations', name: 'reservations_create', methods: ['POST'])]
    public function create(
        Request $request,
        ReservationService $reservationService,
        ValidatorInterface $validator
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['seatIds']) || !is_array($data['seatIds']) || empty($data['seatIds'])) {
            return $this->json(['error' => 'seatIds is required and must be a non-empty array'], Response::HTTP_BAD_REQUEST);
        }

        if (!isset($data['customerName']) || empty($data['customerName'])) {
            return $this->json(['error' => 'customerName is required'], Response::HTTP_BAD_REQUEST);
        }

        $customerEmail = $data['customerEmail'] ?? null;

        try {
            $reservations = $reservationService->createReservations(
                $data['seatIds'],
                $data['customerName'],
                $customerEmail
            );

            $responseData = array_map(function (Reservation $reservation) {
                return [
                    'id' => $reservation->getId(),
                    'seat' => [
                        'id' => $reservation->getSeat()->getId(),
                        'row' => $reservation->getSeat()->getRowNumber(),
                        'number' => $reservation->getSeat()->getSeatNumber(),
                    ],
                    'customerName' => $reservation->getCustomerName(),
                    'customerEmail' => $reservation->getCustomerEmail(),
                    'createdAt' => $reservation->getCreatedAt()->format('Y-m-d H:i:s'),
                ];
            }, $reservations);

            return $this->json($responseData, Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }
}
