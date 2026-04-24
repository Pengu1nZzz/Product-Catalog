<?php

namespace App\UseCases\Product;

use App\Models\Product\Contracts\IProductDatabaseRepository;
use App\Models\Product\DTO\ProductDTO;
use App\UseCases\BaseUseCase;
use App\UseCases\Product\InputDTO\UpdateProductInputDTO;

class UpdateProductUseCase extends BaseUseCase
{
    private ?ProductDTO $outputDto = null;

    public function __construct(private readonly IProductDatabaseRepository $productDatabaseRepository)
    {
    }

    protected function getInputDTOClass(): ?string
    {
        return UpdateProductInputDTO::class;
    }

    public function getOutputDto(): ?ProductDTO
    {
        return $this->outputDto;
    }

    public function execute(): void
    {
        /** @var UpdateProductInputDTO $inputDto */
        $inputDto = $this->inputDto;

        $productDto = new ProductDTO();
        $productDto->name = $inputDto->name;
        $productDto->description = $inputDto->description;
        $productDto->price = $inputDto->price;
        $productDto->categoryId = $inputDto->categoryId;

        $this->outputDto = $this->productDatabaseRepository->update($inputDto->id, $productDto);
    }
}
