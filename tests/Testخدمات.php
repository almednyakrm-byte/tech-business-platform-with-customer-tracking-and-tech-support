<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ServicesController;
use App\Repository\ServicesRepository;
use App\Entity\Services;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testخدمات extends TestCase
{
    private $servicesController;
    private $servicesRepository;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock('PDO');
        $this->servicesRepository = $this->createMock(ServicesRepository::class);
        $this->servicesController = new ServicesController($this->servicesRepository);
    }

    public function testGetServices()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM services')
            ->willReturn($this->createMock('PDOStatement'));

        $this->servicesRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([$this->createMock(Services::class)]);

        $response = $this->servicesController->getServices();
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreateService()
    {
        $request = new Request();
        $request->request->set('name', 'Service Name');
        $request->request->set('description', 'Service Description');

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO services (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock('PDOStatement'));

        $this->servicesRepository->expects($this->once())
            ->method('create')
            ->with($this->createMock(Services::class))
            ->willReturn($this->createMock(Services::class));

        $response = $this->servicesController->createService($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateService()
    {
        $request = new Request();
        $request->request->set('id', 1);
        $request->request->set('name', 'Updated Service Name');
        $request->request->set('description', 'Updated Service Description');

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE services SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock('PDOStatement'));

        $this->servicesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->createMock(Services::class));

        $response = $this->servicesController->updateService($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteService()
    {
        $request = new Request();
        $request->request->set('id', 1);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM services WHERE id = :id')
            ->willReturn($this->createMock('PDOStatement'));

        $this->servicesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->createMock(Services::class));

        $response = $this->servicesController->deleteService($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}


This test file covers the CRUD operations for the 'خدمات' module. It uses mocked PDO statements to simulate database interactions. The tests verify that the correct HTTP status codes are returned for each operation.