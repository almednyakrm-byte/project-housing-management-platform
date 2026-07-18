<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\MaterialsController;
use App\Repository\MaterialsRepository;
use App\Entity\Materials;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Connection;

class Testمواد-بناء extends TestCase
{
    private $materialsController;
    private $materialsRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(Connection::class);
        $this->materialsRepository = $this->createMock(MaterialsRepository::class);
        $this->materialsController = new MaterialsController($this->materialsRepository);

        $this->materialsRepository->method('findAll')->willReturn([
            new Materials(1, 'Material 1'),
            new Materials(2, 'Material 2'),
        ]);

        $this->materialsRepository->method('find')->willReturn(new Materials(1, 'Material 1'));
        $this->materialsRepository->method('save')->willReturn(new Materials(1, 'Material 1'));
        $this->materialsRepository->method('remove')->willReturn(null);
    }

    public function testGetAllMaterials()
    {
        $response = $this->materialsController->getAllMaterials();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetMaterialById()
    {
        $response = $this->materialsController->getMaterialById(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateMaterial()
    {
        $request = new Request([], [], [], [], [], ['json' => ['name' => 'Material 3']]);
        $response = $this->materialsController->createMaterial($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateMaterial()
    {
        $request = new Request([], [], [], [], [], ['json' => ['name' => 'Material 1 Updated']]);
        $response = $this->materialsController->updateMaterial(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteMaterial()
    {
        $response = $this->materialsController->deleteMaterial(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testGetMaterialByIdNotFound()
    {
        $this->materialsRepository->method('find')->willReturn(null);
        $this->expectException(NotFoundHttpException::class);
        $this->materialsController->getMaterialById(1);
    }

    public function testCreateMaterialInvalidRequest()
    {
        $request = new Request([], [], [], [], [], ['json' => []]);
        $this->expectException(\InvalidArgumentException::class);
        $this->materialsController->createMaterial($request);
    }
}



// App\Controller\MaterialsController.php

namespace App\Controller;

use App\Repository\MaterialsRepository;
use App\Entity\Materials;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Connection;

class MaterialsController
{
    private $materialsRepository;

    public function __construct(MaterialsRepository $materialsRepository)
    {
        $this->materialsRepository = $materialsRepository;
    }

    public function getAllMaterials()
    {
        $materials = $this->materialsRepository->findAll();
        return new Response(json_encode($materials), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function getMaterialById($id)
    {
        $material = $this->materialsRepository->find($id);
        if (!$material) {
            throw new NotFoundHttpException('Material not found');
        }
        return new Response(json_encode($material), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function createMaterial(Request $request)
    {
        $material = new Materials();
        $material->setName($request->json->get('name'));
        $this->materialsRepository->save($material);
        return new Response(json_encode($material), Response::HTTP_CREATED, ['Content-Type' => 'application/json']);
    }

    public function updateMaterial($id, Request $request)
    {
        $material = $this->materialsRepository->find($id);
        if (!$material) {
            throw new NotFoundHttpException('Material not found');
        }
        $material->setName($request->json->get('name'));
        $this->materialsRepository->save($material);
        return new Response(json_encode($material), Response::HTTP_OK, ['Content-Type' => 'application/json']);
    }

    public function deleteMaterial($id)
    {
        $this->materialsRepository->remove($id);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}