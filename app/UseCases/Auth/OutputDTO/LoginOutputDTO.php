<?php

namespace App\UseCases\Auth\OutputDTO;

use App\UseCases\Base\DTO\BaseUseCaseDTO;

class LoginOutputDTO extends BaseUseCaseDTO
{
    public string $token;

    public string $name;

    public string $email;
}
