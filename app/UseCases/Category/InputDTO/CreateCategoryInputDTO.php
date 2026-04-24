<?php

namespace App\UseCases\Category\InputDTO;

use App\UseCases\Base\DTO\BaseUseCaseDTO;

class CreateCategoryInputDTO extends BaseUseCaseDTO
{
    /**
     * Category name
     * @var string
     */
    public string $name;

    /**
     * Category description
     * @var string
     */
    public string $description;
}
