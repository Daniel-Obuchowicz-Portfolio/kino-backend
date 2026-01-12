<?php

namespace App\Tests\Controller;

use App\Entity\CinemaHall;
use App\Entity\Seat;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class CinemaHallControllerTest extends WebTestCase
{
    private $client;
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = static::getContainer()->get('doctrine')->getManager();

        $this->entityManager->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->entityManager->rollback();
        $this->entityManager->close();

        parent::tearDown();
    }

    public function testListCinemaHallsReturnsEmptyArray(): void
    {
        $this->client->request('GET', '/api/cinema-halls');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/json');

        $data = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($data);
        $this->assertEmpty($data);
    }

    public function testListCinemaHallsReturnsHalls(): void
    {
        $hall = new CinemaHall();
        $hall->setName('Sala Kinowa 1');
        $hall->setRows(10);
        $hall->setSeatsPerRow(10);

        for ($row = 1; $row <= 10; $row++) {
            for ($seatNum = 1; $seatNum <= 10; $seatNum++) {
                $seat = new Seat();
                $seat->setRowNumber($row);
                $seat->setSeatNumber($seatNum);
                $hall->addSeat($seat);
            }
        }

        $this->entityManager->persist($hall);
        $this->entityManager->flush();

        $this->client->request('GET', '/api/cinema-halls');

        $this->assertResponseIsSuccessful();

        $data = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($data);
        $this->assertCount(1, $data);

        $this->assertEquals('Sala Kinowa 1', $data[0]['name']);
        $this->assertEquals(10, $data[0]['rows']);
        $this->assertEquals(10, $data[0]['seatsPerRow']);
        $this->assertEquals(100, $data[0]['totalSeats']);
        $this->assertCount(100, $data[0]['seats']);
    }

    public function testGetCinemaHallDetail(): void
    {
        $hall = new CinemaHall();
        $hall->setName('Sala VIP');
        $hall->setRows(5);
        $hall->setSeatsPerRow(8);

        for ($row = 1; $row <= 5; $row++) {
            for ($seatNum = 1; $seatNum <= 8; $seatNum++) {
                $seat = new Seat();
                $seat->setRowNumber($row);
                $seat->setSeatNumber($seatNum);
                $hall->addSeat($seat);
            }
        }

        $this->entityManager->persist($hall);
        $this->entityManager->flush();

        $this->client->request('GET', '/api/cinema-halls/' . $hall->getId());

        $this->assertResponseIsSuccessful();

        $data = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertEquals('Sala VIP', $data['name']);
        $this->assertEquals(5, $data['rows']);
        $this->assertEquals(8, $data['seatsPerRow']);
        $this->assertEquals(40, $data['totalSeats']);
        $this->assertCount(40, $data['seats']);
    }

    public function testGetNonExistentCinemaHallReturnsNotFound(): void
    {
        $this->client->request('GET', '/api/cinema-halls/999999');

        $this->assertResponseStatusCodeSame(404);
    }
}
