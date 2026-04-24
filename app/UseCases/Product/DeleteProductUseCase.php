<?php

namespace App\UseCases\Product;

use App\Models\Product\Contracts\IProductDatabaseRepository;
use App\UseCases\BaseUseCase;
use App\UseCases\Product\InputDTO\DeleteProductInputDTO;

class DeleteProductUseCase extends BaseUseCase
{
    public function __construct(private readonly IProductDatabaseRepository $productDatabaseRepository)
    {
    }

    protected function getInputDTOClass(): ?string
    {
        return DeleteProductInputDTO::class;
    }

    public function execute(): void
    {
        /** @var DeleteProductInputDTO $inputDto */
        $inputDto = $this->inputDto;

        $this->productDatabaseRepository->delete($inputDto->id);
    }
}
