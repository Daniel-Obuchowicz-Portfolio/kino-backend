<?php

namespace App\Tests\Service;

use App\Service\ReservationService;
use PHPUnit\Framework\TestCase;

class ReservationServiceTest extends TestCase
{
    private ReservationService $reservationService;

    protected function setUp(): void
    {
        $seatRepository = $this->createMock(\App\Repository\SeatRepository::class);
        $reservationRepository = $this->createMock(\App\Repository\ReservationRepository::class);
        $entityManager = $this->createMock(\Doctrine\ORM\EntityManagerInterface::class);

        $this->reservationService = new ReservationService(
            $seatRepository,
            $reservationRepository,
            $entityManager
        );
    }

    public function testCalculateTotalPriceWithEmptySeats(): void
    {
        $price = $this->reservationService->calculateTotalPrice([], 20.0);
        $this->assertEquals(0.0, $price);
    }

    public function testCalculateTotalPriceWithSingleSeat(): void
    {
        $price = $this->reservationService->calculateTotalPrice([1], 20.0);
        $this->assertEquals(20.0, $price);
    }

    public function testCalculateTotalPriceWithMultipleSeats(): void
    {
        $price = $this->reservationService->calculateTotalPrice([1, 2, 3], 20.0);
        $this->assertEquals(60.0, $price);
    }

    public function testCalculateTotalPriceWithDiscount(): void
    {
        $discountRules = [
            'min_seats' => 5,
            'discount_percent' => 10,
        ];

        $price = $this->reservationService->calculateTotalPrice([1, 2, 3, 4, 5], 20.0, $discountRules);
        $this->assertEquals(90.0, $price);
    }

    public function testCalculateTotalPriceWithoutDiscountWhenBelowMinimum(): void
    {
        $discountRules = [
            'min_seats' => 5,
            'discount_percent' => 10,
        ];

        $price = $this->reservationService->calculateTotalPrice([1, 2, 3], 20.0, $discountRules);
        $this->assertEquals(60.0, $price);
    }

    public function testCalculateTotalPriceWithVipMultiplier(): void
    {
        $discountRules = [
            'vip_multiplier' => 1.5,
        ];

        $price = $this->reservationService->calculateTotalPrice([1, 2], 20.0, $discountRules);
        $this->assertEquals(60.0, $price);
    }

    public function testCalculateTotalPriceWithDiscountAndVipMultiplier(): void
    {
        $discountRules = [
            'min_seats' => 3,
            'discount_percent' => 20,
            'vip_multiplier' => 1.5,
        ];

        $price = $this->reservationService->calculateTotalPrice([1, 2, 3], 20.0, $discountRules);
        $this->assertEquals(72.0, $price);
    }

    public function testCalculateTotalPriceWithZeroDiscount(): void
    {
        $discountRules = [
            'min_seats' => 2,
            'discount_percent' => 0,
        ];

        $price = $this->reservationService->calculateTotalPrice([1, 2], 20.0, $discountRules);
        $this->assertEquals(40.0, $price);
    }

    public function testCalculateTotalPriceWithInvalidDiscountPercent(): void
    {
        $discountRules = [
            'min_seats' => 2,
            'discount_percent' => 150,
        ];

        $price = $this->reservationService->calculateTotalPrice([1, 2], 20.0, $discountRules);
        $this->assertEquals(40.0, $price);
    }

    public function testCalculateTotalPriceThrowsExceptionForNegativePrice(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Base price cannot be negative');

        $this->reservationService->calculateTotalPrice([1], -10.0);
    }

    public function testCalculateTotalPriceRounding(): void
    {
        $discountRules = [
            'min_seats' => 2,
            'discount_percent' => 15,
        ];

        $price = $this->reservationService->calculateTotalPrice([1, 2, 3], 19.99, $discountRules);
        $this->assertEquals(50.97, $price);
    }
}
