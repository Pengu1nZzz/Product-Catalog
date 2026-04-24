<?php

namespace App\Enum;

enum UseCaseSystemNamesEnum: string
{
    case AUTH_LOGIN = 'auth.login';
    case CATEGORY_LIST = 'category.list';
    case PRODUCT_LIST = 'product.list';
    case PRODUCT_GET = 'product.get';
    case PRODUCT_CREATE = 'product.create';
    case PRODUCT_UPDATE = 'product.update';
    case PRODUCT_DELETE = 'product.delete';
}
