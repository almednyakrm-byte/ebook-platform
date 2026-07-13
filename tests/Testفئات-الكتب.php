<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CategoriesController;
use App\Repository\CategoriesRepository;
use App\Entity\Categories;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testفئات-الكتب extends TestCase
{
    private $categoriesController;
    private $categoriesRepository;
    private $categories;

    protected function setUp(): void
    {
        $this->categories = new Categories();
        $this->categoriesRepository = $this->createMock(CategoriesRepository::class);
        $this->categoriesController = new CategoriesController($this->categoriesRepository);
    }

    public function testGetCategories(): void
    {
        $this->categoriesRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([$this->categories]);

        $response = $this->categoriesController->getCategories();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetCategory(): void
    {
        $this->categoriesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->categories);

        $response = $this->categoriesController->getCategory(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetCategoryNotFound(): void
    {
        $this->categoriesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->categoriesController->getCategory(1);
    }

    public function testCreateCategory(): void
    {
        $request = new Request();
        $request->request->set('name', 'Category Name');
        $this->categoriesRepository->expects($this->once())
            ->method('save')
            ->with($this->categories);

        $response = $this->categoriesController->createCategory($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateCategory(): void
    {
        $request = new Request();
        $request->request->set('name', 'Category Name');
        $this->categoriesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->categories);
        $this->categoriesRepository->expects($this->once())
            ->method('save')
            ->with($this->categories);

        $response = $this->categoriesController->updateCategory(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testUpdateCategoryNotFound(): void
    {
        $request = new Request();
        $request->request->set('name', 'Category Name');
        $this->categoriesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->categoriesController->updateCategory(1, $request);
    }

    public function testDeleteCategory(): void
    {
        $this->categoriesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($this->categories);
        $this->categoriesRepository->expects($this->once())
            ->method('remove')
            ->with($this->categories);

        $response = $this->categoriesController->deleteCategory(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteCategoryNotFound(): void
    {
        $this->categoriesRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);
        $this->categoriesController->deleteCategory(1);
    }
}


This test file covers the following scenarios:

- `testGetCategories`: Tests the `getCategories` method to ensure it returns a list of categories.
- `testGetCategory`: Tests the `getCategory` method to ensure it returns a single category by ID.
- `testGetCategoryNotFound`: Tests the `getCategory` method to ensure it throws a `NotFoundHttpException` when the category is not found.
- `testCreateCategory`: Tests the `createCategory` method to ensure it creates a new category.
- `testUpdateCategory`: Tests the `updateCategory` method to ensure it updates an existing category.
- `testUpdateCategoryNotFound`: Tests the `updateCategory` method to ensure it throws a `NotFoundHttpException` when the category is not found.
- `testDeleteCategory`: Tests the `deleteCategory` method to ensure it deletes a category.
- `testDeleteCategoryNotFound`: Tests the `deleteCategory` method to ensure it throws a `NotFoundHttpException` when the category is not found.

Note that this test file assumes that the `CategoriesController` class has the following methods:

- `getCategories`
- `getCategory`
- `createCategory`
- `updateCategory`
- `deleteCategory`

Also, it assumes that the `CategoriesRepository` class has the following methods:

- `findAll`
- `find`
- `save`
- `remove`