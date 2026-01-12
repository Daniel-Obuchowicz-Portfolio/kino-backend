<?php

namespace App\Service;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use App\Repository\SeatRepository;
use Doctrine\ORM\EntityManagerInterface;

class ReservationService
{
    public function __construct(
        private SeatRepository $seatRepository,
        private ReservationRepository $reservationRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Creates multiple reservations for given seat IDs
     *
     * @param array $seatIds
     * @param string $customerName
     * @param string|null $customerEmail
     * @return Reservation[]
     * @throws \Exception
     */
    public function createReservations(array $seatIds, string $customerName, ?string $customerEmail = null): array
    {
        if (empty($seatIds)) {
            throw new \InvalidArgumentException('At least one seat must be selected');
        }

        $seats = $this->seatRepository->findBy(['id' => $seatIds]);

        if (count($seats) !== count($seatIds)) {
            throw new \InvalidArgumentException('One or more seats not found');
        }

        $this->entityManager->beginTransaction();

        try {
            $reservations = [];
            foreach ($seats as $seat) {
                if ($seat->isReserved()) {
                    throw new \RuntimeException(
                        sprintf('Seat %d in row %d is already reserved', $seat->getSeatNumber(), $seat->getRowNumber())
                    );
                }

                $reservation = new Reservation();
                $reservation->setSeat($seat);
                $reservation->setCustomerName($customerName);
                $reservation->setCustomerEmail($customerEmail);

                $this->entityManager->persist($reservation);
                $reservations[] = $reservation;
            }

            $this->entityManager->flush();
            $this->entityManager->commit();

            return $reservations;
        } catch (\Exception $e) {
            $this->entityManager->rollback();
            throw $e;
        }
    }

    /**
     * Calculates total price for reservations
     * This is a non-trivial function that will be tested with unit tests
     *
     * @param array $seatIds
     * @param float $basePrice
     * @param array $discountRules Example: ['min_seats' => 5, 'discount_percent' => 10]
     * @return float
     */
    public function calculateTotalPrice(array $seatIds, float $basePrice = 20.0, array $discountRules = []): float
    {
        if (empty($seatIds)) {
            return 0.0;
        }

        if ($basePrice < 0) {
            throw new \InvalidArgumentException('Base price cannot be negative');
        }

        $seatCount = count($seatIds);
        $totalPrice = $seatCount * $basePrice;

        if (isset($discountRules['min_seats'], $discountRules['discount_percent'])) {
            $minSeats = $discountRules['min_seats'];
            $discountPercent = $discountRules['discount_percent'];

            if ($seatCount >= $minSeats && $discountPercent > 0 && $discountPercent <= 100) {
                $discount = $totalPrice * ($discountPercent / 100);
                $totalPrice -= $discount;
            }
        }

        if (isset($discountRules['vip_multiplier']) && $discountRules['vip_multiplier'] > 0) {
            $totalPrice *= $discountRules['vip_multiplier'];
        }

        return round($totalPrice, 2);
    }
}
