<?php

namespace App\UseCases\Product\InputDTO;

use App\UseCases\Base\DTO\BaseUseCaseDTO;

class CreateProductInputDTO extends BaseUseCaseDTO
{
    public string $name;

    public string $description;

    public float $price;

    public int $categoryId;
}
