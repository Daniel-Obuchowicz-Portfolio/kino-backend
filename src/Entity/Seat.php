<?php

namespace App\Entity;

use App\Repository\SeatRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SeatRepository::class)]
class Seat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'seat_row')]
    #[Assert\Positive]
    private ?int $rowNumber = null;

    #[ORM\Column(name: 'seat_num')]
    #[Assert\Positive]
    private ?int $seatNumber = null;

    #[ORM\ManyToOne(targetEntity: CinemaHall::class, inversedBy: 'seats')]
    #[ORM\JoinColumn(nullable: false)]
    private ?CinemaHall $cinemaHall = null;

    #[ORM\OneToOne(targetEntity: Reservation::class, mappedBy: 'seat')]
    private ?Reservation $reservation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRowNumber(): ?int
    {
        return $this->rowNumber;
    }

    public function setRowNumber(int $rowNumber): static
    {
        $this->rowNumber = $rowNumber;

        return $this;
    }

    public function getSeatNumber(): ?int
    {
        return $this->seatNumber;
    }

    public function setSeatNumber(int $seatNumber): static
    {
        $this->seatNumber = $seatNumber;

        return $this;
    }

    public function getCinemaHall(): ?CinemaHall
    {
        return $this->cinemaHall;
    }

    public function setCinemaHall(?CinemaHall $cinemaHall): static
    {
        $this->cinemaHall = $cinemaHall;

        return $this;
    }

    public function getReservation(): ?Reservation
    {
        return $this->reservation;
    }

    public function setReservation(?Reservation $reservation): static
    {
        if ($reservation === null && $this->reservation !== null) {
            $this->reservation->setSeat(null);
        }

        if ($reservation !== null && $reservation->getSeat() !== $this) {
            $reservation->setSeat($this);
        }

        $this->reservation = $reservation;

        return $this;
    }

    public function isReserved(): bool
    {
        return $this->reservation !== null;
    }
}