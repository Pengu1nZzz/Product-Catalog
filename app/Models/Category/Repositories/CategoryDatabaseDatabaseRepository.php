<?php

namespace App\Models\Category\Repositories;

use App\Models\Base\DTO\ListDTO;
use App\Models\Category\Category;
use App\Models\Category\Contracts\ICategoryDatabaseRepository;
use App\Models\Category\DTO\CategoryDTO;
use Illuminate\Support\Collection;

class CategoryDatabaseDatabaseRepository implements ICategoryDatabaseRepository
{
    public function create(CategoryDTO $dto): CategoryDTO
    {
        $model = Category::query()->create([
            'name' => $dto->name,
            'description' => $dto->description,
        ]);

        return $this->mapCategory($model);
    }

    public function getCategories(?int $limit = null, ?int $offset = null, ?string $sortBy = null, ?string $sortDirection = null): ListDTO
    {
        $listDTO = new ListDTO();
        $query = Category::query();

        if ($sortBy && $sortDirection) {
            $sortColumns = ['id', 'name', 'created_at'];
            if (in_array($sortBy, $sortColumns, true)) {
                $query->orderBy($sortBy, $sortDirection);
            }
        } else {
            $query->orderBy('name');
        }

        $listDTO->count = $query->count();

        if (! is_null($limit)) {
            $query->limit($limit);
        }

        if (! is_null($offset)) {
            $query->offset($offset);
        }

        $listDTO->items = $query->get()->map(fn (Category $category) => $this->mapCategory($category));

        return $listDTO;
    }

    private function mapCategory(Category $category): CategoryDTO
    {
        $dto = new CategoryDTO();
        $dto->fillFromModel($category);

        return $dto;
    }
}
