<?php

namespace App\UseCases\Product;

use App\Models\Product\Contracts\IProductDatabaseRepository;
use App\Models\Product\DTO\ProductDTO;
use App\UseCases\BaseUseCase;
use App\UseCases\Product\InputDTO\GetProductInputDTO;

class GetProductUseCase extends BaseUseCase
{
    private ?ProductDTO $outputDto = null;

    public function __construct(private readonly IProductDatabaseRepository $productDatabaseRepository)
    {
    }

    protected function getInputDTOClass(): ?string
    {
        return GetProductInputDTO::class;
    }

    public function getOutputDto(): ?ProductDTO
    {
        return $this->outputDto;
    }

    public function execute(): void
    {
        /** @var GetProductInputDTO $inputDto */
        $inputDto = $this->inputDto;

        $this->outputDto = $this->productDatabaseRepository->findById($inputDto->id);
    }
}
