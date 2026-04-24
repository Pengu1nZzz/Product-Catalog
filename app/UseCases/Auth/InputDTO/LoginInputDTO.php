<?php

namespace App\UseCases\Auth\InputDTO;

use App\UseCases\Base\DTO\BaseUseCaseDTO;

class LoginInputDTO extends BaseUseCaseDTO
{
    public string $email;

    public string $password;
}
