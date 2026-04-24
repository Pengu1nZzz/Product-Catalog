<?php

namespace App\Http\Controllers\Web;

use App\Enum\UseCaseSystemNamesEnum;
use App\Http\Controllers\Controller;
use App\Models\Base\DTO\PaginatedListDTO;
use App\Models\Category\DTO\CategoryDTO;
use App\Models\Product\DTO\ProductDTO;
use App\UseCases\Category\InputDTO\GetCategoryInputDTO;
use App\UseCases\Category\ListCategoriesUseCase;
use App\UseCases\Product\GetProductUseCase;
use App\UseCases\Product\InputDTO\GetProductInputDTO;
use App\UseCases\Product\InputDTO\ListProductsInputDTO;
use App\UseCases\Product\ListProductsUseCase;
use App\UseCases\UseCaseFactory;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class CatalogPageController extends Controller
{
    public function __construct(private readonly UseCaseFactory $useCaseFactory)
    {
    }

    public function index(): InertiaResponse
    {
        /** @var ListProductsUseCase $productsUseCase */
        $productsUseCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::PRODUCT_LIST->value);
        /** @var ListCategoriesUseCase $categoriesUseCase */
        $categoriesUseCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::CATEGORY_LIST->value);

        $productsInputDto = new ListProductsInputDTO();
        $productsUseCase->setInputDTO($productsInputDto);
        $productsUseCase->execute();

        $categoriesInputDto = new GetCategoryInputDTO();
        $categoriesUseCase->setInputDTO($categoriesInputDto);
        $categoriesUseCase->execute();

        return Inertia::render('Products/Index', [
            'initialProducts' => $this->serializeProductsPaginator($productsUseCase->getOutputDto()),
            'categories' => $categoriesUseCase->getOutputDto()->items->map(
                fn (CategoryDTO $category) => $this->serializeCategory($category)
            )->values(),
        ]);
    }

    public function show(int $id): InertiaResponse
    {
        /** @var GetProductUseCase $productUseCase */
        $productUseCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::PRODUCT_GET->value);

        $inputDto = new GetProductInputDTO();
        $inputDto->id = $id;
        $productUseCase->setInputDTO($inputDto);
        $productUseCase->execute();

        $product = $productUseCase->getOutputDto();

        abort_if(! $product, Response::HTTP_NOT_FOUND);

        return Inertia::render('Products/Show', [
            'product' => $this->serializeProduct($product),
        ]);
    }

    private function serializeProductsPaginator(PaginatedListDTO $dto): array
    {
        return [
            'data' => $dto->items->map(fn (ProductDTO $product) => $this->serializeProduct($product))->values(),
            'meta' => [
                'current_page' => $dto->currentPage,
                'last_page' => $dto->lastPage,
                'per_page' => $dto->perPage,
                'total' => $dto->count,
            ],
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
            'category' => $product->category ? $this->serializeCategory($product->category) : null,
        ];
    }

    private function serializeCategory(CategoryDTO $category): array
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'description' => $category->description,
        ];
    }
}
