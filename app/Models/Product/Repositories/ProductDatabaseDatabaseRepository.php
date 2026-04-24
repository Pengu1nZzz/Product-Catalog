<?php

namespace App\Models\Product\Repositories;

use App\Models\Base\DTO\PaginatedListDTO;
use App\Models\Category\Category;
use App\Models\Category\DTO\CategoryDTO;
use App\Models\Product\Contracts\IProductDatabaseRepository;
use App\Models\Product\DTO\ProductDTO;
use App\Models\Product\Product;

class ProductDatabaseDatabaseRepository implements IProductDatabaseRepository
{
    public function paginate(
        int $page,
        int $perPage,
        ?int $categoryId = null,
        ?string $sortBy = null,
        ?string $sortDirection = null,
        ?string $search = null,
    ): PaginatedListDTO {
        $query = Product::query()->with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('description', 'ilike', "%{$search}%");
            });
        }

        if ($sortBy && $sortDirection) {
            $sortColumns = ['id', 'name', 'price', 'created_at'];
            if (in_array($sortBy, $sortColumns, true)) {
                $query->orderBy($sortBy, $sortDirection);
            }
        } else {
            $query->latest();
        }

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);

        $dto = new PaginatedListDTO();
        $dto->count = $paginator->total();
        $dto->currentPage = $paginator->currentPage();
        $dto->lastPage = $paginator->lastPage();
        $dto->perPage = $paginator->perPage();
        $dto->items = $paginator->getCollection()->map(fn (Product $product) => $this->mapProduct($product));

        return $dto;
    }

    public function findById(int $id): ?ProductDTO
    {
        $product = Product::query()
            ->with('category')
            ->find($id);

        return $product ? $this->mapProduct($product) : null;
    }

    public function create(ProductDTO $dto): ProductDTO
    {
        $product = Product::query()->create([
            'name' => $dto->name,
            'description' => $dto->description,
            'price' => $dto->price,
            'category_id' => $dto->categoryId,
        ])->load('category');

        return $this->mapProduct($product);
    }

    public function update(int $id, ProductDTO $dto): ?ProductDTO
    {
        $product = Product::query()->find($id);

        if (! $product) {
            return null;
        }

        $product->update([
            'name' => $dto->name,
            'description' => $dto->description,
            'price' => $dto->price,
            'category_id' => $dto->categoryId,
        ]);

        return $this->mapProduct($product->fresh('category'));
    }

    public function delete(int $id): void
    {
        Product::query()->whereKey($id)->delete();
    }

    private function mapProduct(Product $product): ProductDTO
    {
        $dto = new ProductDTO();
        $dto->fillFromModel($product);
        $dto->price = (float) $product->price;
        $dto->categoryId = $product->category_id;
        $dto->category = $product->relationLoaded('category') && $product->category
            ? $this->mapCategory($product->category)
            : null;

        return $dto;
    }

    private function mapCategory(Category $category): CategoryDTO
    {
        $dto = new CategoryDTO();
        $dto->fillFromModel($category);

        return $dto;
    }
}
