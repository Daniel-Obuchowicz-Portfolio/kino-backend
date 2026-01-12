<?php

namespace App\Controller;

use App\Entity\CinemaHall;
use App\Repository\CinemaHallRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api', name: 'api_')]
class CinemaHallController extends AbstractController
{
    #[Route('/cinema-halls', name: 'cinema_halls_list', methods: ['GET'])]
    public function list(CinemaHallRepository $cinemaHallRepository): JsonResponse
    {
        $halls = $cinemaHallRepository->findAll();

        $data = array_map(function (CinemaHall $hall) {
            $seats = [];
            foreach ($hall->getSeats() as $seat) {
                $seats[] = [
                    'id' => $seat->getId(),
                    'row' => $seat->getRowNumber(),
                    'number' => $seat->getSeatNumber(),
                    'reserved' => $seat->isReserved(),
                ];
            }

            return [
                'id' => $hall->getId(),
                'name' => $hall->getName(),
                'rows' => $hall->getRows(),
                'seatsPerRow' => $hall->getSeatsPerRow(),
                'totalSeats' => $hall->getTotalSeats(),
                'seats' => $seats,
            ];
        }, $halls);

        return $this->json($data);
    }

    #[Route('/cinema-halls/{id}', name: 'cinema_hall_detail', methods: ['GET'])]
    public function detail(CinemaHall $hall): JsonResponse
    {
        $seats = [];
        foreach ($hall->getSeats() as $seat) {
            $seats[] = [
                'id' => $seat->getId(),
                'row' => $seat->getRowNumber(),
                'number' => $seat->getSeatNumber(),
                'reserved' => $seat->isReserved(),
            ];
        }

        return $this->json([
            'id' => $hall->getId(),
            'name' => $hall->getName(),
            'rows' => $hall->getRows(),
            'seatsPerRow' => $hall->getSeatsPerRow(),
            'totalSeats' => $hall->getTotalSeats(),
            'seats' => $seats,
        ]);
    }
}
