<?php

namespace App\Http\Controllers\Web;

use App\Enum\UseCaseSystemNamesEnum;
use App\Http\Controllers\Controller;
use App\Models\Base\DTO\PaginatedListDTO;
use App\Models\Category\DTO\CategoryDTO;
use App\Models\Product\DTO\ProductDTO;
use App\UseCases\Base\Exceptions\UseCaseNotFoundException;
use App\UseCases\Category\InputDTO\GetCategoryInputDTO;
use App\UseCases\Category\ListCategoriesUseCase;
use App\UseCases\Product\GetProductUseCase;
use App\UseCases\Product\InputDTO\GetProductInputDTO;
use App\UseCases\Product\InputDTO\ListProductsInputDTO;
use App\UseCases\Product\ListProductsUseCase;
use App\UseCases\UseCaseFactory;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class AdminProductPageController extends Controller
{
    public function __construct(private readonly UseCaseFactory $useCaseFactory)
    {
    }

    /**
     * @throws UseCaseNotFoundException
     * @throws BindingResolutionException
     */
    public function index(): Response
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

        return Inertia::render('Admin/Products/Index', [
            'initialProducts' => $this->serializeProductsPaginator($productsUseCase->getOutputDto()),
            'categories' => $categoriesUseCase->getOutputDto()->items->map(
                fn (CategoryDTO $category) => $this->serializeCategory($category)
            )->values(),
        ]);
    }

    /**
     * @throws UseCaseNotFoundException
     * @throws BindingResolutionException
     */
    public function create(): Response
    {
        /** @var ListCategoriesUseCase $categoriesUseCase */
        $categoriesUseCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::CATEGORY_LIST->value);

        $inputDto = new GetCategoryInputDTO();
        $categoriesUseCase->setInputDTO($inputDto);
        $categoriesUseCase->execute();

        return Inertia::render('Admin/Products/Create', [
            'categories' => $categoriesUseCase->getOutputDto()->items->map(
                fn (CategoryDTO $category) => $this->serializeCategory($category)
            )->values(),
        ]);
    }

    /**
     * @throws UseCaseNotFoundException
     * @throws BindingResolutionException
     */
    public function edit(int $id): Response
    {
        /** @var GetProductUseCase $productUseCase */
        $productUseCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::PRODUCT_GET->value);
        /** @var ListCategoriesUseCase $categoriesUseCase */
        $categoriesUseCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::CATEGORY_LIST->value);

        $productInputDto = new GetProductInputDTO();
        $productInputDto->id = $id;
        $productUseCase->setInputDTO($productInputDto);
        $productUseCase->execute();

        $product = $productUseCase->getOutputDto();
        abort_if(! $product, ResponseAlias::HTTP_NOT_FOUND);

        $categoriesInputDto = new GetCategoryInputDTO();
        $categoriesUseCase->setInputDTO($categoriesInputDto);
        $categoriesUseCase->execute();

        return Inertia::render('Admin/Products/Edit', [
            'product' => $this->serializeProduct($product),
            'categories' => $categoriesUseCase->getOutputDto()->items->map(
                fn (CategoryDTO $category) => $this->serializeCategory($category)
            )->values(),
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
