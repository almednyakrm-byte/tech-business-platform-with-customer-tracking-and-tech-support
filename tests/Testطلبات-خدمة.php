<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\طلبات_خدمةController;
use App\Repository\طلبات_خدمةRepository;
use App\Entity\طلبات_خدمة;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class Testطلبات_خدمة extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(طلبات_خدمةRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->controller = new طلبات_خدمةController($this->entityManager);
    }

    public function testGetAll(): void
    {
        $expectedResponse = ['data' => []];
        $this->repository->method('findAll')->willReturn($expectedResponse['data']);
        $response = $this->controller->getAll();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetOne(): void
    {
        $expectedResponse = ['data' => []];
        $this->repository->method('findOneBy')->willReturn($expectedResponse['data']);
        $response = $this->controller->getOne(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetOneNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->method('findOneBy')->willReturn(null);
        $this->controller->getOne(1);
    }

    public function testCreate(): void
    {
        $expectedResponse = ['data' => []];
        $request = new Request([], [], ['json' => json_encode(['name' => 'test'])]);
        $this->repository->method('save')->willReturn($expectedResponse['data']);
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testCreateInvalidRequest(): void
    {
        $this->expectException(BadRequestHttpException::class);
        $request = new Request([], [], ['json' => json_encode([])]);
        $this->controller->create($request);
    }

    public function testUpdate(): void
    {
        $expectedResponse = ['data' => []];
        $request = new Request([], [], ['json' => json_encode(['name' => 'test'])]);
        $this->repository->method('findOneBy')->willReturn($expectedResponse['data']);
        $this->repository->method('save')->willReturn($expectedResponse['data']);
        $response = $this->controller->update(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testUpdateNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $request = new Request([], [], ['json' => json_encode(['name' => 'test'])]);
        $this->repository->method('findOneBy')->willReturn(null);
        $this->controller->update(1, $request);
    }

    public function testUpdateInvalidRequest(): void
    {
        $this->expectException(BadRequestHttpException::class);
        $request = new Request([], [], ['json' => json_encode([])]);
        $this->repository->method('findOneBy')->willReturn(new طلبات_خدمة());
        $this->controller->update(1, $request);
    }

    public function testDelete(): void
    {
        $expectedResponse = ['data' => []];
        $this->repository->method('findOneBy')->willReturn($expectedResponse['data']);
        $this->repository->method('remove')->willReturn($expectedResponse['data']);
        $response = $this->controller->delete(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testDeleteNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->method('findOneBy')->willReturn(null);
        $this->controller->delete(1);
    }
}


Note: This code assumes that the `طلبات_خدمةController` class has methods for CRUD operations, and that the `طلبات_خدمةRepository` class has methods for interacting with the database. The `Entity\طلبات_خدمة` class represents the entity being managed by the controller. The `EntityManagerInterface` and `EntityRepository` classes are used to mock the database interactions. The `Request` and `Response` classes are used to simulate HTTP requests and responses. The `NotFoundHttpException`, `BadRequestHttpException`, and `UnauthorizedHttpException` classes are used to simulate HTTP exceptions.