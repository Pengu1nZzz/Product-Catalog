<?php

namespace App\Models\Product\DTO;

use App\Models\Base\DTO\ModelDTO;
use App\Models\Category\DTO\CategoryDTO;

class ProductDTO extends ModelDTO
{
    protected array $exceptAutoFields = ['category'];

    public int $id;

    public string $name;

    public string $description;

    public float $price;

    public int $categoryId;

    public ?CategoryDTO $category = null;

    public function fillFromModel(\Illuminate\Database\Eloquent\Model $model): void
    {
        parent::fillFromModel($model);

        if ($model->relationLoaded('category') && $model->category !== null) {
            $this->category = new CategoryDTO();
            $this->category->fillFromModel($model->category);
        }
    }
}
