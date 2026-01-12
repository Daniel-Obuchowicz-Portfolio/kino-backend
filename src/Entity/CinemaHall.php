<?php

namespace App\Entity;

use App\Repository\CinemaHallRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CinemaHallRepository::class)]
class CinemaHall
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $name = null;

    #[ORM\Column(name: 'num_rows')]
    #[Assert\Positive]
    private ?int $rows = null;

    #[ORM\Column]
    #[Assert\Positive]
    private ?int $seatsPerRow = null;

    #[ORM\OneToMany(targetEntity: Seat::class, mappedBy: 'cinemaHall', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $seats;

    public function __construct()
    {
        $this->seats = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getRows(): ?int
    {
        return $this->rows;
    }

    public function setRows(int $rows): static
    {
        $this->rows = $rows;

        return $this;
    }

    public function getSeatsPerRow(): ?int
    {
        return $this->seatsPerRow;
    }

    public function setSeatsPerRow(int $seatsPerRow): static
    {
        $this->seatsPerRow = $seatsPerRow;

        return $this;
    }

    /**
     * @return Collection<int, Seat>
     */
    public function getSeats(): Collection
    {
        return $this->seats;
    }

    public function addSeat(Seat $seat): static
    {
        if (!$this->seats->contains($seat)) {
            $this->seats->add($seat);
            $seat->setCinemaHall($this);
        }

        return $this;
    }

    public function removeSeat(Seat $seat): static
    {
        if ($this->seats->removeElement($seat)) {
            if ($seat->getCinemaHall() === $this) {
                $seat->setCinemaHall(null);
            }
        }

        return $this;
    }

    public function getTotalSeats(): int
    {
        return $this->rows * $this->seatsPerRow;
    }
}