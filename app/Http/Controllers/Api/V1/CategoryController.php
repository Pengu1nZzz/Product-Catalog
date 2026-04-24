<?php

namespace App\Http\Controllers\Api\V1;

use App\Enum\UseCaseSystemNamesEnum;
use App\Http\Controllers\Controller;
use App\Models\Category\DTO\CategoryDTO;
use App\UseCases\Category\ListCategoriesUseCase;
use App\UseCases\UseCaseFactory;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function __construct(private readonly UseCaseFactory $useCaseFactory)
    {
    }

    public function index(): JsonResponse
    {
        /** @var ListCategoriesUseCase $useCase */
        $useCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::CATEGORY_LIST->value);

        $inputDto = new \App\UseCases\Category\InputDTO\GetCategoryInputDTO();
        $useCase->setInputDTO($inputDto);
        $useCase->execute();

        return response()->json([
            'data' => $useCase->getOutputDto()->items->map(
                fn (CategoryDTO $category) => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                ]
            )->values(),
        ]);
    }
}
