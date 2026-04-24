<?php

namespace App\UseCases\Product\InputDTO;

use App\UseCases\Base\DTO\BaseUseCaseDTO;

class DeleteProductInputDTO extends BaseUseCaseDTO
{
    public int $id;
}
