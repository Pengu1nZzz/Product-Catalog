<?php

namespace App\UseCases\Auth;

use App\Models\User\User;
use App\UseCases\Auth\InputDTO\LoginInputDTO;
use App\UseCases\Auth\OutputDTO\LoginOutputDTO;
use App\UseCases\BaseUseCase;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;

class LoginUseCase extends BaseUseCase
{
    private LoginOutputDTO $outputDto;

    protected function getInputDTOClass(): ?string
    {
        return LoginInputDTO::class;
    }

    public function getOutputDto(): LoginOutputDTO
    {
        return $this->outputDto;
    }

    public function execute(): void
    {
        /** @var LoginInputDTO $inputDto */
        $inputDto = $this->inputDto;

        $user = User::query()->where('email', $inputDto->email)->first();

        if (! $user || ! Hash::check($inputDto->password, $user->password)) {
            throw new AuthenticationException('Invalid credentials.');
        }

        $token = $user->createToken('admin-panel-token')->plainTextToken;

        $outputDto = new LoginOutputDTO();
        $outputDto->token = $token;
        $outputDto->name = $user->name;
        $outputDto->email = $user->email;

        $this->outputDto = $outputDto;
    }
}
