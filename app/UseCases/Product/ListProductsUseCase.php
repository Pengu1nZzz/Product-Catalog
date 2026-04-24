<?php

namespace App\UseCases\Product;

use App\Models\Base\DTO\PaginatedListDTO;
use App\Models\Product\Contracts\IProductDatabaseRepository;
use App\UseCases\BaseUseCase;
use App\UseCases\Product\InputDTO\ListProductsInputDTO;

class ListProductsUseCase extends BaseUseCase
{
    private PaginatedListDTO $outputDto;

    public function __construct(private readonly IProductDatabaseRepository $productDatabaseRepository)
    {
    }

    protected function getInputDTOClass(): ?string
    {
        return ListProductsInputDTO::class;
    }

    public function getOutputDto(): PaginatedListDTO
    {
        return $this->outputDto;
    }

    public function execute(): void
    {
        /** @var ListProductsInputDTO $inputDto */
        $inputDto = $this->inputDto;

        $this->outputDto = $this->productDatabaseRepository->paginate(
            page: $inputDto->page,
            perPage: $inputDto->perPage,
            categoryId: $inputDto->categoryId,
            search: $inputDto->search,
        );
    }
}
