<?php

namespace App\UseCases\Category;

use App\Models\Category\Contracts\ICategoryDatabaseRepository;
use App\Models\Category\DTO\CategoryDTO;
use App\UseCases\BaseUseCase;
use App\UseCases\Category\InputDTO\CreateCategoryInputDTO;

class CreateCategoryUseCase extends BaseUseCase
{
    public function __construct(protected ICategoryDatabaseRepository $categoryDatabaseRepository)
    {
    }

    protected function getInputDTOClass(): ?string
    {
        return CreateCategoryInputDTO::class;
    }

    public function execute(): void
    {
        $inputDto = $this->inputDto;
        $categoryDTO = new CategoryDTO();
        $categoryDTO->name = $inputDto->name;
        $categoryDTO->description = $inputDto->description;
        $this->categoryDatabaseRepository->create($categoryDTO);
    }
}
