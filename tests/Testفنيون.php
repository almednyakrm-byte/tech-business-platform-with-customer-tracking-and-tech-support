<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testفنيون extends TestCase
{
    private $client;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->client = new Client();
        $this->pdoMock = $this->createMock(PDO::class);
    }

    public function testGetفنيون()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM فنيون')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->client->request('GET', '/فنيون');
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testPostفنيون()
    {
        $data = [
            'name' => 'فني',
            'email' => 'fni@example.com',
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO فنيون (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->client->request('POST', '/فنيون', [], [], [], json_encode($data));
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testPutفنيون()
    {
        $data = [
            'name' => 'فني',
            'email' => 'fni@example.com',
        ];

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE فنيون SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->client->request('PUT', '/فنيون/1', [], [], [], json_encode($data));
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteفنيون()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM فنيون WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->client->request('DELETE', '/فنيون/1');
        $response = $this->client->getResponse();
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }
}


Note: This code assumes that you have a `Client` instance and a `PDO` mock object set up in your test class. The `setUp` method is used to create these objects. The `testGetفنيون`, `testPostفنيون`, `testPutفنيون`, and `testDeleteفنيون` methods test the GET, POST, PUT, and DELETE requests respectively. The `PDO` mock object is used to simulate the database interactions.