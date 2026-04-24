<?php

namespace App\Http\Controllers\Api\V1;

use App\Enum\UseCaseSystemNamesEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Base\DTO\PaginatedListDTO;
use App\Models\Product\DTO\ProductDTO;
use App\UseCases\Base\Exceptions\UseCaseNotFoundException;
use App\UseCases\Product\CreateProductUseCase;
use App\UseCases\Product\GetProductUseCase;
use App\UseCases\Product\InputDTO\CreateProductInputDTO;
use App\UseCases\Product\InputDTO\DeleteProductInputDTO;
use App\UseCases\Product\InputDTO\GetProductInputDTO;
use App\UseCases\Product\InputDTO\ListProductsInputDTO;
use App\UseCases\Product\InputDTO\UpdateProductInputDTO;
use App\UseCases\Product\ListProductsUseCase;
use App\UseCases\Product\UpdateProductUseCase;
use App\UseCases\UseCaseFactory;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(private readonly UseCaseFactory $useCaseFactory)
    {
    }

    /**
     * @throws UseCaseNotFoundException
     * @throws BindingResolutionException
     */
    public function index(): JsonResponse
    {
        /** @var ListProductsUseCase $useCase */
        $useCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::PRODUCT_LIST->value);

        $inputDto = new ListProductsInputDTO();
        $inputDto->page = max(1, request()->integer('page', 1));
        $inputDto->perPage = 15;
        $inputDto->categoryId = request()->filled('category_id') ? request()->integer('category_id') : null;
        $inputDto->search = request()->filled('search') ? request()->string('search')->trim()->toString() : null;

        $useCase->setInputDTO($inputDto);
        $useCase->execute();

        $result = $useCase->getOutputDto();

        return response()->json([
            'data' => $result->items->map(fn (ProductDTO $product) => $this->serializeProduct($product))->values(),
            'meta' => $this->serializeMeta($result),
        ]);
    }

    /**
     * @throws UseCaseNotFoundException
     * @throws BindingResolutionException
     */
    public function show(int $id): JsonResponse
    {
        /** @var GetProductUseCase $useCase */
        $useCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::PRODUCT_GET->value);

        $inputDto = new GetProductInputDTO();
        $inputDto->id = $id;

        $useCase->setInputDTO($inputDto);
        $useCase->execute();

        $product = $useCase->getOutputDto();

        if (! $product) {
            abort(404);
        }

        return response()->json([
            'data' => $this->serializeProduct($product),
        ]);
    }

    /**
     * @throws UseCaseNotFoundException
     * @throws BindingResolutionException
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        /** @var CreateProductUseCase $useCase */
        $useCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::PRODUCT_CREATE->value);

        $inputDto = new CreateProductInputDTO();
        $inputDto->name = $request->string('name')->toString();
        $inputDto->description = $request->string('description')->toString();
        $inputDto->price = (float) $request->input('price');
        $inputDto->categoryId = $request->integer('category_id');

        $useCase->setInputDTO($inputDto);
        $useCase->execute();

        return response()->json([
            'data' => $this->serializeProduct($useCase->getOutputDto()),
        ], 201);
    }

    /**
     * @throws UseCaseNotFoundException
     * @throws BindingResolutionException
     */
    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        /** @var UpdateProductUseCase $useCase */
        $useCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::PRODUCT_UPDATE->value);

        $inputDto = new UpdateProductInputDTO();
        $inputDto->id = $id;
        $inputDto->name = $request->string('name')->toString();
        $inputDto->description = $request->string('description')->toString();
        $inputDto->price = (float) $request->input('price');
        $inputDto->categoryId = $request->integer('category_id');

        $useCase->setInputDTO($inputDto);
        $useCase->execute();

        $product = $useCase->getOutputDto();

        if (! $product) {
            abort(404);
        }

        return response()->json([
            'data' => $this->serializeProduct($product),
        ]);
    }

    /**
     * @throws UseCaseNotFoundException
     * @throws BindingResolutionException
     */
    public function destroy(int $id): JsonResponse
    {
        $useCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::PRODUCT_DELETE->value);

        $inputDto = new DeleteProductInputDTO();
        $inputDto->id = $id;

        $useCase->setInputDTO($inputDto);
        $useCase->execute();

        return response()->json([], 204);
    }

    private function serializeMeta(PaginatedListDTO $dto): array
    {
        return [
            'current_page' => $dto->currentPage,
            'last_page' => $dto->lastPage,
            'per_page' => $dto->perPage,
            'total' => $dto->count,
        ];
    }

    private function serializeProduct(ProductDTO $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'short_description' => str($product->description)->limit(120)->toString(),
            'price' => number_format($product->price, 2, '.', ''),
            'category_id' => $product->categoryId,
            'category' => $product->category ? [
                'id' => $product->category->id,
                'name' => $product->category->name,
                'description' => $product->category->description,
            ] : null,
        ];
    }
}
