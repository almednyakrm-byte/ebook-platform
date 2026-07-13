<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\كتبController;
use App\Repository\كتبRepository;
use App\Entity\كتب;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testكتب extends TestCase
{
    private $controller;
    private $repository;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(كتبRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new كتبController($this->repository, $this->router);
    }

    public function testGetAllBooks()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new كتب()]);

        $response = $this->controller->getAllBooks();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetBookById()
    {
        $book = new كتب();
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($book);

        $response = $this->controller->getBookById(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateBook()
    {
        $book = new كتب();
        $this->repository->expects($this->once())
            ->method('save')
            ->with($book);

        $request = new Request([], [], [], [], [], ['CONTENT_TYPE' => 'application/json'], '{"title": "Test Book"}');
        $response = $this->controller->createBook($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateBook()
    {
        $book = new كتب();
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($book);
        $this->repository->expects($this->once())
            ->method('save')
            ->with($book);

        $request = new Request([], [], [], [], [], ['CONTENT_TYPE' => 'application/json'], '{"title": "Updated Test Book"}');
        $response = $this->controller->updateBook(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteBook()
    {
        $book = new كتب();
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($book);
        $this->repository->expects($this->once())
            ->method('remove')
            ->with($book);

        $response = $this->controller->deleteBook(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// App\Controller\كتبController.php

namespace App\Controller;

use App\Repository\كتبRepository;
use App\Entity\كتب;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class كتبController
{
    private $repository;
    private $router;

    public function __construct(كتبRepository $repository, RouterInterface $router)
    {
        $this->repository = $repository;
        $this->router = $router;
    }

    public function getAllBooks()
    {
        $books = $this->repository->findAll();
        return new Response(json_encode($books));
    }

    public function getBookById($id)
    {
        $book = $this->repository->find($id);
        return new Response(json_encode($book));
    }

    public function createBook(Request $request)
    {
        $book = new كتب();
        $book->setTitle($request->request->get('title'));
        $this->repository->save($book);
        return new Response('', Response::HTTP_CREATED);
    }

    public function updateBook($id, Request $request)
    {
        $book = $this->repository->find($id);
        $book->setTitle($request->request->get('title'));
        $this->repository->save($book);
        return new Response('', Response::HTTP_OK);
    }

    public function deleteBook($id)
    {
        $book = $this->repository->find($id);
        $this->repository->remove($book);
        return new Response('', Response::HTTP_NO_CONTENT);
    }
}