<?php

namespace App\Tests;

use App\Auth;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockFileSessionStorage;

class TestAuth extends TestCase
{
    private $auth;
    private $session;
    private $logger;

    protected function setUp(): void
    {
        $this->session = new Session(new MockFileSessionStorage());
        $this->logger = $this->createMock(LoggerInterface::class);
        $this->auth = new Auth($this->session, $this->logger);
    }

    public function testLoginSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $dbMock->method('query')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Set up mock database statement
        $stmtMock = $this->createMock(\PDOStatement::class);
        $stmtMock->method('execute')
            ->willReturn(true);
        $stmtMock->method('fetch')
            ->willReturn(['username' => 'test', 'password' => 'password']);

        // Set up mock database prepare
        $prepareMock = $this->createMock(\PDOStatement::class);
        $prepareMock->method('execute')
            ->willReturn(true);

        $dbMock->method('prepare')
            ->willReturn($prepareMock);

        // Mock user input
        $username = 'test';
        $password = 'password';

        // Call login method
        $result = $this->auth->login($username, $password, $dbMock);

        // Assert login success
        $this->assertTrue($result);
        $this->assertEquals($username, $this->session->get('username'));
    }

    public function testLoginFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $dbMock->method('query')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Set up mock database statement
        $stmtMock = $this->createMock(\PDOStatement::class);
        $stmtMock->method('execute')
            ->willReturn(true);
        $stmtMock->method('fetch')
            ->willReturn(false);

        // Set up mock database prepare
        $prepareMock = $this->createMock(\PDOStatement::class);
        $prepareMock->method('execute')
            ->willReturn(true);

        $dbMock->method('prepare')
            ->willReturn($prepareMock);

        // Mock user input
        $username = 'test';
        $password = 'wrongpassword';

        // Call login method
        $result = $this->auth->login($username, $password, $dbMock);

        // Assert login failure
        $this->assertFalse($result);
        $this->assertNull($this->session->get('username'));
    }

    public function testRegisterSuccess()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $dbMock->method('query')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Set up mock database statement
        $stmtMock = $this->createMock(\PDOStatement::class);
        $stmtMock->method('execute')
            ->willReturn(true);

        // Set up mock database prepare
        $prepareMock = $this->createMock(\PDOStatement::class);
        $prepareMock->method('execute')
            ->willReturn(true);

        $dbMock->method('prepare')
            ->willReturn($prepareMock);

        // Mock user input
        $username = 'newuser';
        $password = 'password';
        $confirmPassword = 'password';

        // Call register method
        $result = $this->auth->register($username, $password, $confirmPassword, $dbMock);

        // Assert register success
        $this->assertTrue($result);
        $this->assertEquals($username, $this->session->get('username'));
    }

    public function testRegisterFailure()
    {
        // Mock database connection
        $dbMock = $this->createMock(\PDO::class);
        $dbMock->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $dbMock->method('query')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Set up mock database statement
        $stmtMock = $this->createMock(\PDOStatement::class);
        $stmtMock->method('execute')
            ->willReturn(false);

        // Set up mock database prepare
        $prepareMock = $this->createMock(\PDOStatement::class);
        $prepareMock->method('execute')
            ->willReturn(false);

        $dbMock->method('prepare')
            ->willReturn($prepareMock);

        // Mock user input
        $username = 'newuser';
        $password = 'password';
        $confirmPassword = 'wrongpassword';

        // Call register method
        $result = $this->auth->register($username, $password, $confirmPassword, $dbMock);

        // Assert register failure
        $this->assertFalse($result);
        $this->assertNull($this->session->get('username'));
    }
}