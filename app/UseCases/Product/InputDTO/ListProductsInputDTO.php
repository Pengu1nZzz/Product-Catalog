<?php

namespace App\UseCases\Product\InputDTO;

use App\UseCases\Base\DTO\BaseUseCaseDTO;

class ListProductsInputDTO extends BaseUseCaseDTO
{
    public int $page = 1;

    public int $perPage = 15;

    public ?int $categoryId = null;

    public ?string $search = null;
}
