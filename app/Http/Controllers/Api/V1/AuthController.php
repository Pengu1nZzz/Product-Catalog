<?php

namespace App\Http\Controllers\Api\V1;

use App\Enum\UseCaseSystemNamesEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\UseCases\Auth\InputDTO\LoginInputDTO;
use App\UseCases\Auth\LoginUseCase;
use App\UseCases\Base\Exceptions\UseCaseNotFoundException;
use App\UseCases\UseCaseFactory;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(private readonly UseCaseFactory $useCaseFactory)
    {
    }

    /**
     * @throws UseCaseNotFoundException
     * @throws BindingResolutionException
     * @throws AuthenticationException
     */
    public function login(LoginRequest $request): JsonResponse
    {
        /** @var LoginUseCase $useCase */
        $useCase = $this->useCaseFactory->createUseCase(UseCaseSystemNamesEnum::AUTH_LOGIN->value);

        $inputDto = new LoginInputDTO();
        $inputDto->email = $request->string('email')->toString();
        $inputDto->password = $request->string('password')->toString();

        $useCase->setInputDTO($inputDto);
        $useCase->execute();

        $output = $useCase->getOutputDto();

        return response()->json([
            'token' => $output->token,
            'user' => [
                'name' => $output->name,
                'email' => $output->email,
            ],
        ]);
    }

    public function logout(): JsonResponse
    {
        request()->user()?->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }
}
