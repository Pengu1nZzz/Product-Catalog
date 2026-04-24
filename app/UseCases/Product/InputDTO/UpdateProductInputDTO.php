<?php

namespace App\UseCases\Product\InputDTO;

use App\UseCases\Base\DTO\BaseUseCaseDTO;

class UpdateProductInputDTO extends BaseUseCaseDTO
{
    public int $id;

    public string $name;

    public string $description;

    public float $price;

    public int $categoryId;
}
