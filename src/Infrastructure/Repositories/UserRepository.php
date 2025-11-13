<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\User;
use App\Domain\Repositories\UserRepositoryInterface;
use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Password;
use App\Domain\ValueObjects\UserId;
use App\Domain\ValueObjects\UserName;
use App\Infrastructure\Utils\DateTimeConverter;
use Illuminate\Support\Facades\DB;

final class UserRepository implements UserRepositoryInterface
{
    /**
     * ユーザー一覧
     * 
     * @see UserRepositoryInterface::findAll()
     * @return User[]
     */
    public function findAll(): array
    {
        $rows = DB::table('users')->get();

        return $rows->map(fn($row) => $this->toEntity($row))->toArray();
    }

    /**
     * ユーザーをIDで検索する
     * 
     * @see UserRepositoryInterface::findById()
     * @param UserId $id
     * @return User|null
     */
    public function findById(UserId $id): ?User
    {
        $row = DB::table('users')
            ->where('uuid', $id->toString())
            ->first();

        if ($row === null) {
            return null;
        }

        return $this->toEntity($row);
    }

    /**
     * ユーザーをメールアドレスで検索する
     * 
     * @see UserRepositoryInterface::findByEmail()
     * @param Email $email
     * @return User|null
     */
    public function findByEmail(Email $email): ?User
    {
        $row = DB::table('users')
            ->where('email', $email->toString())
            ->first();

        if ($row === null) {
            return null;
        }

        return $this->toEntity($row);
    }

    /**
     * ユーザーを保存する （登録または更新）
     * 
     * @see UserRepositoryInterface::save()
     * @param User $user
     * @return void
     */
    public function save(User $user): void
    {
        $userData = [
            'uuid' => $user->getId()->toString(),
            'email' => $user->getEmail()->toString(),
            'password' => $user->getPassword()->toString(),
            'name' => $user->getName()?->toString(),
            'created_at' => $user->getCreatedAt(),
            'updated_at' => $user->getUpdatedAt(),
        ];

        // 存在チェック
        $exists = DB::table('users')
            ->where('uuid', $user->getId()->toString())
            ->exists();
        if ($exists) {
            // 更新
            DB::table('users')
                ->where('uuid', $user->getId()->toString())
                ->update($userData);
        } else {
            // 登録
            DB::table('users')->insert($userData);
        }
    }

    /**
     * ユーザー削除
     * 
     * @see UserRepositoryInterface::delete()
     * @param UserId $id
     * @return void
     */
    public function delete(UserId $id): void
    {
        DB::table('users')
            ->where('uuid', $id->toString())
            ->delete();
    }

    /**
     * エンティティに変換する
     * 
     * @param object $row
     * @see User::reconstitute()
     * @return User
     */
    private function toEntity(object $row): User
    {
        $createdAt = DateTimeConverter::toDateTimeImmutable($row->created_at);

        $updatedAt = $row->updated_at !== null
            ? DateTimeConverter::toDateTimeImmutable($row->updated_at)
            : null;

        $name = null;
        if (isset($row->name) && $row->name !== null && $row->name !== '') {
            $name = UserName::fromFullName($row->name);
        }

        return User::reconstitute(
            UserId::fromString($row->uuid),
            Email::fromString($row->email),
            Password::fromHash($row->password),
            $createdAt,
            $updatedAt,
            $name
        );
    }
}
