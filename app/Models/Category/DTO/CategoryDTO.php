<?php

namespace App\Models\Category\DTO;

use App\Models\Base\DTO\ModelDTO;

class CategoryDTO extends ModelDTO
{
    public int $id;

    public string $name;

    public string $description;
}
