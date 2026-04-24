<?php

use App\Enum\UseCaseSystemNamesEnum;
use App\UseCases\Auth\LoginUseCase;
use App\UseCases\Category\ListCategoriesUseCase;
use App\UseCases\Product\CreateProductUseCase;
use App\UseCases\Product\DeleteProductUseCase;
use App\UseCases\Product\GetProductUseCase;
use App\UseCases\Product\ListProductsUseCase;
use App\UseCases\Product\UpdateProductUseCase;

return [
    'mapping' => [
        UseCaseSystemNamesEnum::AUTH_LOGIN->value => LoginUseCase::class,
        UseCaseSystemNamesEnum::CATEGORY_LIST->value => ListCategoriesUseCase::class,
        UseCaseSystemNamesEnum::PRODUCT_LIST->value => ListProductsUseCase::class,
        UseCaseSystemNamesEnum::PRODUCT_GET->value => GetProductUseCase::class,
        UseCaseSystemNamesEnum::PRODUCT_CREATE->value => CreateProductUseCase::class,
        UseCaseSystemNamesEnum::PRODUCT_UPDATE->value => UpdateProductUseCase::class,
        UseCaseSystemNamesEnum::PRODUCT_DELETE->value => DeleteProductUseCase::class,
    ],
];
