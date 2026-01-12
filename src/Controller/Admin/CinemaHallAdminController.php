<?php

namespace App\Controller\Admin;

use App\Entity\CinemaHall;
use App\Entity\Seat;
use App\Repository\CinemaHallRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route("/api/admin/cinema-halls", name: "api_admin_cinema_halls_")]
#[IsGranted("ROLE_ADMIN")]
class CinemaHallAdminController extends AbstractController
{
    #[Route("", name: "list", methods: ["GET"])]
    public function list(CinemaHallRepository $repository): JsonResponse
    {
        $halls = $repository->findAll();

        $data = array_map(function (CinemaHall $hall) {
            return [
                "id" => $hall->getId(),
                "name" => $hall->getName(),
                "rows" => $hall->getRows(),
                "seatsPerRow" => $hall->getSeatsPerRow(),
                "totalSeats" => $hall->getTotalSeats(),
            ];
        }, $halls);

        return $this->json($data);
    }

    #[Route("", name: "create", methods: ["POST"])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data["name"], $data["rows"], $data["seatsPerRow"])) {
            return $this->json(
                ["error" => "Missing required fields: name, rows, seatsPerRow"],
                Response::HTTP_BAD_REQUEST
            );
        }

        $hall = new CinemaHall();
        $hall->setName($data["name"]);
        $hall->setRows((int) $data["rows"]);
        $hall->setSeatsPerRow((int) $data["seatsPerRow"]);

        $errors = $validator->validate($hall);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[
                $error->getPropertyPath()
                ] = $error->getMessage();
            }
            return $this->json(
                ["errors" => $errorMessages],
                Response::HTTP_BAD_REQUEST
            );
        }

        for ($row = 1; $row <= $hall->getRows(); $row++) {
            for (
                $seatNum = 1;
                $seatNum <= $hall->getSeatsPerRow();
                $seatNum++
            ) {
                $seat = new Seat();
                $seat->setRowNumber($row);
                $seat->setSeatNumber($seatNum);
                $hall->addSeat($seat);
            }
        }

        $entityManager->persist($hall);
        $entityManager->flush();

        return $this->json(
            [
                "id" => $hall->getId(),
                "name" => $hall->getName(),
                "rows" => $hall->getRows(),
                "seatsPerRow" => $hall->getSeatsPerRow(),
                "totalSeats" => $hall->getTotalSeats(),
            ],
            Response::HTTP_CREATED
        );
    }

    #[Route("/{id}", name: "show", methods: ["GET"])]
    public function show(CinemaHall $hall): JsonResponse
    {
        return $this->json([
            "id" => $hall->getId(),
            "name" => $hall->getName(),
            "rows" => $hall->getRows(),
            "seatsPerRow" => $hall->getSeatsPerRow(),
            "totalSeats" => $hall->getTotalSeats(),
        ]);
    }

    #[Route("/{id}", name: "update", methods: ["PUT", "PATCH"])]
    public function update(
        CinemaHall $hall,
        Request $request,
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (isset($data["name"])) {
            $hall->setName($data["name"]);
        }

        if (isset($data["rows"])) {
            $hall->setRows((int) $data["rows"]);
        }

        if (isset($data["seatsPerRow"])) {
            $hall->setSeatsPerRow((int) $data["seatsPerRow"]);
        }

        $errors = $validator->validate($hall);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[
                $error->getPropertyPath()
                ] = $error->getMessage();
            }
            return $this->json(
                ["errors" => $errorMessages],
                Response::HTTP_BAD_REQUEST
            );
        }

        $entityManager->flush();

        return $this->json([
            "id" => $hall->getId(),
            "name" => $hall->getName(),
            "rows" => $hall->getRows(),
            "seatsPerRow" => $hall->getSeatsPerRow(),
            "totalSeats" => $hall->getTotalSeats(),
        ]);
    }

    #[Route("/{id}", name: "delete", methods: ["DELETE"])]
    public function delete(
        CinemaHall $hall,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        // Check if any seats have reservations
        // Check if any seats have reservations

        $hasReservations = false;

        foreach ($hall->getSeats() as $seat) {
            if ($seat->isReserved()) {
                $hasReservations = true;

                break;
            }
        }

        if ($hasReservations) {
            return $this->json(
                [
                    "error" =>
                        "Cannot delete cinema hall with active reservations. Please cancel all reservations first.",
                ],
                Response::HTTP_CONFLICT
            );
        }

        $entityManager->remove($hall);
        $entityManager->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
