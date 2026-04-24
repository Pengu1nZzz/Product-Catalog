<?php

namespace App\UseCases\Category;

use App\Models\Base\DTO\ListDTO;
use App\Models\Category\Contracts\ICategoryDatabaseRepository;
use App\UseCases\BaseUseCase;
use App\UseCases\Category\InputDTO\GetCategoryInputDTO;

class ListCategoriesUseCase extends BaseUseCase
{
    private ListDTO $outputDto;

    public function __construct(private readonly ICategoryDatabaseRepository $categoryDatabaseRepository)
    {
    }

    protected function getInputDTOClass(): ?string
    {
        return GetCategoryInputDTO::class;
    }

    public function getOutputDto(): ListDTO
    {
        return $this->outputDto;
    }

    public function execute(): void
    {
        /** @var GetCategoryInputDTO $inputDto */
        $inputDto = $this->inputDto;

        $this->outputDto = $this->categoryDatabaseRepository->getCategories(
            limit: $inputDto->limit,
            offset: $inputDto->offset,
            sortBy: $inputDto->sortBy,
            sortDirection: $inputDto->sortDirection,
        );
    }
}
