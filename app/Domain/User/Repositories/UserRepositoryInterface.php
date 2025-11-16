<?php

declare(strict_types=1);

namespace App\Domain\User\Repositories;

use App\Domain\User\Entities\User;
use App\Domain\User\ValueObjects\Email;
use App\Domain\User\ValueObjects\UserId;

interface IUserRepository
{
    /**
     * ユーザーをIDで検索する
     * 
     * @param UserId $id
     * @return User|null
     */
    public function findById(UserId $id): ?User;

    /**
     * ユーザーをメールアドレスで検索する
     * 
     * @param Email $email
     * @return User|null
     */
    public function findByEmail(Email $email): ?User;

    /**
     * ユーザーを保存する
     * 
     * @param User $user
     * @return void
     */
    public function save(User $user): void;

    /**
     * ユーザーを削除する
     * 
     * @param UserId $id
     * @return void
     */
    public function delete(UserId $id): void;

    /**
     * ユーザー一覧を取得する
     * 
     * @return User[]
     */
    public function findAll(): array;
}


