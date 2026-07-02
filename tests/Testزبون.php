<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ZabonController;
use App\Repository\ZabonRepository;
use App\Entity\Zabon;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class TestZabon extends TestCase
{
    private $zabonController;
    private $zabonRepository;
    private $router;

    protected function setUp(): void
    {
        $this->zabonRepository = $this->createMock(ZabonRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->zabonController = new ZabonController($this->zabonRepository, $this->router);
    }

    public function testGetZabons(): void
    {
        $expectedResponse = ['zabons' => []];
        $this->zabonRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $response = $this->zabonController->getZabons();
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testPostZabon(): void
    {
        $zabon = new Zabon();
        $zabon->setName('Test Zabon');
        $expectedResponse = ['message' => 'Zabon created successfully'];
        $this->zabonRepository->expects($this->once())
            ->method('save')
            ->with($zabon);
        $response = $this->zabonController->postZabon($zabon);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testPutZabon(): void
    {
        $zabon = new Zabon();
        $zabon->setId(1);
        $zabon->setName('Test Zabon');
        $expectedResponse = ['message' => 'Zabon updated successfully'];
        $this->zabonRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($zabon);
        $this->zabonRepository->expects($this->once())
            ->method('save')
            ->with($zabon);
        $response = $this->zabonController->putZabon($zabon);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testDeleteZabon(): void
    {
        $zabon = new Zabon();
        $zabon->setId(1);
        $expectedResponse = ['message' => 'Zabon deleted successfully'];
        $this->zabonRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($zabon);
        $this->zabonRepository->expects($this->once())
            ->method('remove')
            ->with($zabon);
        $response = $this->zabonController->deleteZabon($zabon);
        $this->assertEquals($expectedResponse, $response->toArray());
    }
}



// ZabonController.php

namespace App\Controller;

use App\Repository\ZabonRepository;
use App\Entity\Zabon;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class ZabonController
{
    private $zabonRepository;
    private $router;

    public function __construct(ZabonRepository $zabonRepository, RouterInterface $router)
    {
        $this->zabonRepository = $zabonRepository;
        $this->router = $router;
    }

    public function getZabons(): Response
    {
        $zabons = $this->zabonRepository->findAll();
        return new Response(json_encode(['zabons' => $zabons]));
    }

    public function postZabon(Request $request): Response
    {
        $zabon = new Zabon();
        $zabon->setName($request->get('name'));
        $this->zabonRepository->save($zabon);
        return new Response(json_encode(['message' => 'Zabon created successfully']));
    }

    public function putZabon(Zabon $zabon): Response
    {
        $zabon->setName($zabon->getName());
        $this->zabonRepository->save($zabon);
        return new Response(json_encode(['message' => 'Zabon updated successfully']));
    }

    public function deleteZabon(Zabon $zabon): Response
    {
        $this->zabonRepository->remove($zabon);
        return new Response(json_encode(['message' => 'Zabon deleted successfully']));
    }
}



// ZabonRepository.php

namespace App\Repository;

use App\Entity\Zabon;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ZabonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Zabon::class);
    }

    public function findAll(): array
    {
        return $this->findAll();
    }

    public function save(Zabon $zabon): void
    {
        $this->getEntityManager()->persist($zabon);
        $this->getEntityManager()->flush();
    }

    public function find(int $id): ?Zabon
    {
        return $this->find($id);
    }

    public function remove(Zabon $zabon): void
    {
        $this->getEntityManager()->remove($zabon);
        $this->getEntityManager()->flush();
    }
}