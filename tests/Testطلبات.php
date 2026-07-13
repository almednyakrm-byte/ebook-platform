<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\طلباتController;
use App\Repository\طلباتRepository;
use App\Entity\طلبات;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class Testطلبات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->controller = new طلباتController($this->repository = $this->createMock(طلباتRepository::class));
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->repository->method('getEntityManager')->willReturn($this->entityManager);
    }

    public function testGetAll(): void
    {
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('findAll')->willReturn([$this->createMock(طلبات::class)]);

        $request = new Request();
        $response = $this->controller->getAll($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOne(): void
    {
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('find')->willReturn($this->createMock(طلبات::class));

        $request = new Request();
        $response = $this->controller->getOne($request, 1);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOneNotFound(): void
    {
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('find')->willReturn(null);

        $request = new Request();
        $this->expectException(NotFoundHttpException::class);
        $this->controller->getOne($request, 1);
    }

    public function testCreate(): void
    {
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('create')->willReturn($this->createMock(طلبات::class));

        $request = new Request();
        $request->request->set('name', 'test');
        $response = $this->controller->create($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdate(): void
    {
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('find')->willReturn($this->createMock(طلبات::class));

        $request = new Request();
        $request->request->set('name', 'test');
        $response = $this->controller->update($request, 1);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testUpdateNotFound(): void
    {
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('find')->willReturn(null);

        $request = new Request();
        $this->expectException(NotFoundHttpException::class);
        $this->controller->update($request, 1);
    }

    public function testDelete(): void
    {
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('find')->willReturn($this->createMock(طلبات::class));

        $request = new Request();
        $response = $this->controller->delete($request, 1);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteNotFound(): void
    {
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('find')->willReturn(null);

        $request = new Request();
        $this->expectException(NotFoundHttpException::class);
        $this->controller->delete($request, 1);
    }
}