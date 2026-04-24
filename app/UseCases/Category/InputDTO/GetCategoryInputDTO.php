<?php

namespace App\UseCases\Category\InputDTO;

use App\UseCases\Base\DTO\BaseUseCaseDTO;

class GetCategoryInputDTO extends BaseUseCaseDTO
{
    /**
     * Limit value
     * @var int|null
     */
    public int|null $limit = null;

    /**
     * Offset value
     * @var int|null
     */
    public int|null $offset = null;

    /**
     * Sort by value
     * @var string|null
     */
    public ?string $sortBy = null;

    /**
     * Sort direction value
     * @var string|null
     */
    public ?string $sortDirection = null;
}
