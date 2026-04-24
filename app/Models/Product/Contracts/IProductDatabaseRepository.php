<?php

namespace App\Models\Product\Contracts;

use App\Models\Base\DTO\PaginatedListDTO;
use App\Models\Product\DTO\ProductDTO;

interface IProductDatabaseRepository
{
    public function paginate(
        int $page,
        int $perPage,
        ?int $categoryId = null,
        ?string $sortBy = null,
        ?string $sortDirection = null,
        ?string $search = null,
    ): PaginatedListDTO;

    public function findById(int $id): ?ProductDTO;

    public function create(ProductDTO $dto): ProductDTO;

    public function update(int $id, ProductDTO $dto): ?ProductDTO;

    public function delete(int $id): void;
}
