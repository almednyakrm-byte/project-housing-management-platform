<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\MoawinBanaaController;
use App\Repository\MoawinBanaaRepository;
use App\Service\MoawinBanaaService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestMoawinBanaa extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(MoawinBanaaRepository::class);
        $this->service = $this->createMock(MoawinBanaaService::class);
        $this->controller = new MoawinBanaaController($this->repository, $this->service);
    }

    public function testGetMoawinBanaa()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Moawin Banaa 1'],
                ['id' => 2, 'name' => 'Moawin Banaa 2'],
            ]);

        $request = new Request();
        $response = $this->controller->getMoawinBanaa($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostMoawinBanaa()
    {
        $this->service->expects($this->once())
            ->method('createMoawinBanaa')
            ->with(['name' => 'Moawin Banaa 1'])
            ->willReturn(['id' => 1, 'name' => 'Moawin Banaa 1']);

        $request = new Request([], [], ['name' => 'Moawin Banaa 1']);
        $response = $this->controller->postMoawinBanaa($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutMoawinBanaa()
    {
        $this->service->expects($this->once())
            ->method('updateMoawinBanaa')
            ->with(1, ['name' => 'Moawin Banaa 1']);

        $request = new Request([], [], ['name' => 'Moawin Banaa 1']);
        $response = $this->controller->putMoawinBanaa(1, $request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteMoawinBanaa()
    {
        $this->service->expects($this->once())
            ->method('deleteMoawinBanaa')
            ->with(1);

        $request = new Request();
        $response = $this->controller->deleteMoawinBanaa(1, $request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}



// MoawinBanaaController.php
namespace App\Controller;

use App\Repository\MoawinBanaaRepository;
use App\Service\MoawinBanaaService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class MoawinBanaaController
{
    private $repository;
    private $service;

    public function __construct(MoawinBanaaRepository $repository, MoawinBanaaService $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getMoawinBanaa(Request $request)
    {
        $moawinBanaas = $this->repository->findAll();
        return new Response(json_encode($moawinBanaas), 200);
    }

    public function postMoawinBanaa(Request $request)
    {
        $moawinBanaa = $this->service->createMoawinBanaa($request->request->all());
        return new Response(json_encode($moawinBanaa), 201);
    }

    public function putMoawinBanaa($id, Request $request)
    {
        $this->service->updateMoawinBanaa($id, $request->request->all());
        return new Response('', 200);
    }

    public function deleteMoawinBanaa($id, Request $request)
    {
        $this->service->deleteMoawinBanaa($id);
        return new Response('', 204);
    }
}



// MoawinBanaaService.php
namespace App\Service;

class MoawinBanaaService
{
    public function createMoawinBanaa(array $data)
    {
        // Create a new MoawinBanaa entity
        // ...
        return ['id' => 1, 'name' => 'Moawin Banaa 1'];
    }

    public function updateMoawinBanaa($id, array $data)
    {
        // Update a MoawinBanaa entity
        // ...
    }

    public function deleteMoawinBanaa($id)
    {
        // Delete a MoawinBanaa entity
        // ...
    }
}



// MoawinBanaaRepository.php
namespace App\Repository;

class MoawinBanaaRepository
{
    public function findAll()
    {
        // Return a list of MoawinBanaa entities
        // ...
        return [
            ['id' => 1, 'name' => 'Moawin Banaa 1'],
            ['id' => 2, 'name' => 'Moawin Banaa 2'],
        ];
    }
}