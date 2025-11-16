<?php

declare(strict_types=1);

namespace App\Application\User\Services;

use App\Application\User\Commands\ChangePasswordCommand;
use App\Application\User\Commands\CreateUserCommand;
use App\Application\User\Commands\UpdateUserCommand;
use App\Application\User\DTOs\UserDTO;
use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\IUserRepository;
use App\Domain\User\ValueObjects\Email;
use App\Domain\User\ValueObjects\Password;
use App\Domain\User\ValueObjects\UserId;
use App\Domain\User\ValueObjects\UserName;
use InvalidArgumentException;

final class UserApplicationService
{
    /**
     * コンストラクタ
     * 
     * @param IUserRepository $userRepository
     */
    public function __construct(
        private readonly IUserRepository $userRepository
    ) {
        //
    }

    /**
     * ユーザー一覧を取得する
     * 
     * @return UserDTO[]
     */
    public function listUsers(): array
    {
        // ユーザー一覧を取得する
        $users = $this->userRepository->findAll();

        // DTO(Data Transfer Object)に変換して返す
        return array_map(fn(User $user) => $this->toDTO($user), $users);
    }

    /**
     * ユーザーを作成する
     * 
     * @param CreateUserCommand $dto
     * @return UserDTO
     */
    public function createUser(CreateUserCommand $dto): UserDTO
    {
        // メールアドレスがすでに存在するかチェックする
        $email = Email::fromString($dto->email);
        $existingUser = $this->userRepository->findByEmail($email);
        if ($existingUser !== null) {
            // ユーザーがすでに存在する場合はエラーを返す
            throw new InvalidArgumentException("User with email {$dto->email} already exists");
        }

        // ユーザーを作成する
        $name = $dto->name !== null ? UserName::fromFullName($dto->name) : null;

        $user = User::create(
            UserId::generate(),
            $email,
            Password::fromPlainText($dto->password),
            $name
        );

        // ユーザーを保存する (登録)
        $this->userRepository->save($user);

        // DTO(Data Transfer Object)に変換して返す
        return $this->toDTO($user);
    }

    /**
     * ユーザーを取得する
     * 
     * @param string $userId
     * @return UserDTO|null
     */
    public function getUser(string $userId): ?UserDTO
    {
        // ユーザーIDを検索する
        $id = UserId::fromString($userId);
        $user = $this->userRepository->findById($id);
        if ($user === null) {
            return null;
        }

        // DTO(Data Transfer Object)に変換して返す
        return $this->toDTO($user);
    }

    /**
     * ユーザーをメールアドレスで取得する
     * 
     * @param string $email
     * @return UserDTO|null
     */
    public function getUserByEmail(string $email): ?UserDTO
    {
        // メールアドレスを検索する
        $emailVO = Email::fromString($email);
        $user = $this->userRepository->findByEmail($emailVO);
        if ($user === null) {
            return null;
        }

        // DTO(Data Transfer Object)に変換して返す
        return $this->toDTO($user);
    }

    /**
     * ユーザーを更新する
     * 
     * @param string $userId
     * @param UpdateUserCommand $dto
     * @return UserDTO
     */
    public function updateUser(string $userId, UpdateUserCommand $dto): UserDTO
    {
        // ユーザーを取得する
        $id = UserId::fromString($userId);
        $user = $this->userRepository->findById($id);
        if ($user === null) {
            // ユーザーが存在しない場合はエラーを返す
            throw new InvalidArgumentException("User not found with ID: {$userId}");
        }

        // 名前
        if ($dto->name !== null) {
            // 名前を更新する
            $user->updateName(UserName::fromFullName($dto->name));
        }

        // メールアドレス
        if ($dto->email !== null) {
            // 新しいメールアドレスがすでに存在するかチェックする
            // ※ 自分のメールアドレスは、チェックの対象外にする
            $newEmail = Email::fromString($dto->email);
            $existingUser = $this->userRepository->findByEmail($newEmail);
            if ($existingUser !== null && !$existingUser->getId()->equals($id)) {
                throw new InvalidArgumentException("Email {$dto->email} is already in use");
            }

            // メールアドレスを更新する
            $user->updateEmail($newEmail);
        }

        // ユーザーを保存する (更新)
        $this->userRepository->save($user);

        // DTO(Data Transfer Object)に変換して返す
        return $this->toDTO($user);
    }

    /**
     * パスワードを変更する
     * 
     * @param ChangePasswordCommand $dto
     * @return void
     */
    public function changePassword(ChangePasswordCommand $dto): void
    {
        // ユーザーを取得する
        $userId = UserId::fromString($dto->userId);
        $user = $this->userRepository->findById($userId);
        if ($user === null) {
            // ユーザーが存在しない場合はエラーを返す
            throw new InvalidArgumentException("User not found with ID: {$dto->userId}");
        }

        // 現在のパスワードが正しいかチェックする
        if (!$user->verifyPassword($dto->currentPassword)) {
            throw new InvalidArgumentException("Current password is incorrect");
        }

        // パスワードを更新する
        $newPassword = Password::fromPlainText($dto->newPassword);
        $user->changePassword($newPassword);

        // ユーザーを保存する (更新)
        $this->userRepository->save($user);
    }

    /**
     * ユーザーを削除する
     * 
     * @param string $userId
     * @return void
     */
    public function deleteUser(string $userId): void
    {
        // ユーザーを取得する
        $id = UserId::fromString($userId);
        $user = $this->userRepository->findById($id);
        if ($user === null) {
            // ユーザーが存在しない場合はエラーを返す
            throw new InvalidArgumentException("User not found with ID: {$userId}");
        }

        // ユーザーを削除する
        $this->userRepository->delete($id);
    }

    /**
     * エンティティをDTOに変換する
     * 
     * @param User $user
     * @return UserDTO
     */
    private function toDTO(User $user): UserDTO
    {
        // DTO(Data Transfer Object)に変換して返す
        return new UserDTO(
            id: $user->getId()->toString(),
            email: $user->getEmail()->toString(),
            name: $user->getName()?->toString(),
            createdAt: $user->getCreatedAt()->format('Y-m-d H:i:s'),
            updatedAt: $user->getUpdatedAt()?->format('Y-m-d H:i:s'),
        );
    }
}
