<?php

namespace Tests\Unit\Domain\User\Entities;

use App\Domain\User\Entities\User;
use App\Domain\User\ValueObjects\Email;
use App\Domain\User\ValueObjects\Password;
use App\Domain\User\ValueObjects\UserId;
use App\Domain\User\ValueObjects\UserName;
use PHPUnit\Framework\TestCase;
use DateTimeImmutable;

class UserTest extends TestCase
{
    /**
     * ユーザーを作成した際の初期状態を確認するテスト
     */
    public function test_create_initializes_fields_and_allows_verification(): void
    {
        $id = UserId::generate();
        $email = Email::fromString('john.doe@example.com');
        $password = Password::fromPlainText('P@ssword1');
        $name = UserName::fromFullName('John Doe');
        $user = User::create($id, $email, $password, $name);

        $this->assertTrue($user->getId()->equals($id));
        $this->assertSame('john.doe@example.com', (string) $user->getEmail());
        $this->assertSame('John Doe', (string) $user->getName());
        $this->assertTrue($user->getPassword()->verify('P@ssword1'));
        $this->assertInstanceOf(DateTimeImmutable::class, $user->getCreatedAt());
        $this->assertNull($user->getUpdatedAt());
    }

    /**
     * ユーザー名を更新した際の状態を確認するテスト
     */
    public function test_update_name_sets_name_and_updates_updated_at(): void
    {
        $user = User::create(
            UserId::generate(),
            Email::fromString('a@b.com'),
            Password::fromPlainText('secretPwd'),
            null,
        );

        $this->assertNull($user->getName());
        $this->assertNull($user->getUpdatedAt());

        $user->updateName(UserName::fromFullName('Alice'));

        $this->assertSame('Alice', (string) $user->getName());
        $this->assertInstanceOf(DateTimeImmutable::class, $user->getUpdatedAt());
    }

    /**
     * パスワードを変更した際の状態を確認するテスト
     */
    public function test_change_password_updates_hash_and_sets_updated_at(): void
    {
        $user = User::create(
            UserId::generate(),
            Email::fromString('a@b.com'),
            Password::fromPlainText('oldPassword'),
            null,
        );

        $this->assertTrue($user->verifyPassword('oldPassword'));
        $this->assertFalse($user->verifyPassword('newPassword123'));
        $this->assertNull($user->getUpdatedAt());

        $user->changePassword(Password::fromPlainText('newPassword123'));

        $this->assertTrue($user->verifyPassword('newPassword123'));
        $this->assertFalse($user->verifyPassword('oldPassword'));
        $this->assertInstanceOf(DateTimeImmutable::class, $user->getUpdatedAt());
    }

    /**
     * 既存のユーザーを再構築した際の状態を確認するテスト
     */
    public function test_reconstitute_restores_existing_user_state(): void
    {
        $id = UserId::generate();
        $email = Email::fromString('john@example.com');
        $password = Password::fromPlainText('somePass123');
        $created = new DateTimeImmutable('-2 days');
        $updated = new DateTimeImmutable('-1 day');
        $name = UserName::fromFullName('John Example');

        $user = User::reconstitute($id, $email, $password, $created, $updated, $name);

        $this->assertTrue($user->getId()->equals($id));
        $this->assertSame((string) $email, (string) $user->getEmail());
        $this->assertSame((string) $name, (string) $user->getName());
        $this->assertSame($created->format('Y-m-d H:i:s'), $user->getCreatedAt()->format('Y-m-d H:i:s'));
        $this->assertSame($updated->format('Y-m-d H:i:s'), $user->getUpdatedAt()->format('Y-m-d H:i:s'));
    }
}
