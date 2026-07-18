<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

class Testمشاريع extends TestCase
{
    private $mockPdo;
    private $request;
    private $response;
    private $stream;

    protected function setUp(): void
    {
        $this->mockPdo = $this->createMock(\PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
        $this->stream = $this->createMock(StreamInterface::class);
    }

    public function testGetمشاريع()
    {
        $this->request->method('getMethod')
            ->willReturn('GET');

        $this->mockPdo->method('query')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new مشاريعController($this->mockPdo);
        $response = $controller->handle($this->request);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostمشاريع()
    {
        $this->request->method('getMethod')
            ->willReturn('POST');

        $this->request->method('getParsedBody')
            ->willReturn(['name' => 'Test Project']);

        $this->mockPdo->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new مشاريعController($this->mockPdo);
        $response = $controller->handle($this->request);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutمشاريع()
    {
        $this->request->method('getMethod')
            ->willReturn('PUT');

        $this->request->method('getParsedBody')
            ->willReturn(['name' => 'Updated Test Project']);

        $this->mockPdo->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new مشاريعController($this->mockPdo);
        $response = $controller->handle($this->request);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteمشاريع()
    {
        $this->request->method('getMethod')
            ->willReturn('DELETE');

        $this->mockPdo->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new مشاريعController($this->mockPdo);
        $response = $controller->handle($this->request);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}