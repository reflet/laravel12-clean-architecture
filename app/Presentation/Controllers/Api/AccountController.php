<?php

declare(strict_types=1);

namespace App\Presentation\Controllers\Api;

use App\Application\User\Commands\ChangePasswordCommand;
use App\Application\User\Commands\CreateUserCommand;
use App\Application\User\Commands\UpdateUserCommand;
use App\Application\User\Services\UserApplicationService;
use App\Presentation\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AccountController extends Controller
{
    public function __construct(
        private readonly UserApplicationService $userService
    ) {
        //
    }

    /**
     * ユーザーを一覧取得する
     * 
     * @return JsonResponse
     * @throws \Exception
     */
    public function index(): JsonResponse
    {
        try {
            $users = $this->userService->listUsers();

            return response()->json([
                'success' => true,
                'data' => $users,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * ユーザーを新規登録する
     * 
     * @param Request $request
     * @return JsonResponse
     * @throws \InvalidArgumentException
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string|min:8',
            'name' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $dto = new CreateUserCommand(
                email: $request->input('email'),
                password: $request->input('password'),
                name: $request->input('name'),
            );

            $user = $this->userService->createUser($dto);

            return response()->json([
                'success' => true,
                'data' => $user,
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * ユーザーを取得する
     * 
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     * @throws \InvalidArgumentException
     */
    public function show(Request $request, string $id): JsonResponse
    {
        try {
            $user = $this->userService->getUser($id);

            if ($user === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $user,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * ユーザーを更新する
     * 
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     * @throws \InvalidArgumentException
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|string|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $dto = new UpdateUserCommand(
                name: $request->input('name'),
                email: $request->input('email'),
            );

            $user = $this->userService->updateUser($id, $dto);

            return response()->json([
                'success' => true,
                'data' => $user,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * パスワードを変更する
     * 
     * @param Request $request
     * @return JsonResponse
     * @throws \InvalidArgumentException
     */
    public function changePassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|string',
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $dto = new ChangePasswordCommand(
                userId: $request->input('user_id'),
                currentPassword: $request->input('current_password'),
                newPassword: $request->input('new_password'),
            );

            $this->userService->changePassword($dto);

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully',
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * ユーザーを削除する
     * 
     * @param string $id
     * @return JsonResponse
     * @throws \InvalidArgumentException
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $this->userService->deleteUser($id);

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully',
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
