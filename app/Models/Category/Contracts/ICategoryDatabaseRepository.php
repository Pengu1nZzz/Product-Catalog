<?php

namespace App\Models\Category\Contracts;

use App\Models\Base\DTO\ListDTO;
use App\Models\Category\DTO\CategoryDTO;

interface ICategoryDatabaseRepository
{
    public function create(CategoryDTO $dto): CategoryDTO;

    public function getCategories(?int $limit = null, ?int $offset = null, ?string $sortBy = null, ?string $sortDirection = null): ListDTO;
}
