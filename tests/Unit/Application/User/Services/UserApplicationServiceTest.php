<?php

namespace Tests\Unit\Application\User\Services;

use Tests\Mocks\Infrastructure\User\Repositories\InMemoryUserRepository;
use App\Application\User\Commands\ChangePasswordCommand;
use App\Application\User\Commands\CreateUserCommand;
use App\Application\User\Commands\UpdateUserCommand;
use App\Application\User\Services\UserApplicationService;
use App\Domain\User\ValueObjects\UserId;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class UserApplicationServiceTest extends TestCase
{
    private UserApplicationService $service;
    private InMemoryUserRepository $repo;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repo = new InMemoryUserRepository();
        $this->service = new UserApplicationService($this->repo);
    }

    public function test_create_user_success_and_persists_in_repository(): void
    {
        $dto = new CreateUserCommand(email: 'user@example.com', password: 'StrongPass1', name: 'User One');
        $created = $this->service->createUser($dto);

        $this->assertSame('user@example.com', $created->email);
        $this->assertSame('User One', $created->name);
        $this->assertCount(1, $this->repo->findAll());
    }

    public function test_create_user_fails_when_email_already_exists(): void
    {
        $this->service->createUser(new CreateUserCommand('dup@example.com', 'StrongPass1', 'Dup'));

        $this->expectException(InvalidArgumentException::class);
        $this->service->createUser(new CreateUserCommand('dup@example.com', 'StrongPass2', 'Dup2'));
    }

    public function test_list_and_get_user(): void
    {
        $u1 = $this->service->createUser(new CreateUserCommand('a@example.com', 'StrongPass1', 'A'));
        $u2 = $this->service->createUser(new CreateUserCommand('b@example.com', 'StrongPass1', 'B'));

        $list = $this->service->listUsers();
        $this->assertCount(2, $list);

        $got = $this->service->getUser($u1->id);
        $this->assertNotNull($got);
        $this->assertSame('a@example.com', $got->email);

        $byEmail = $this->service->getUserByEmail('b@example.com');
        $this->assertNotNull($byEmail);
        $this->assertSame($u2->id, $byEmail->id);
    }

    public function test_update_user_name_and_email_with_conflict_check(): void
    {
        $u1 = $this->service->createUser(new CreateUserCommand('a@example.com', 'StrongPass1', 'A'));
        $u2 = $this->service->createUser(new CreateUserCommand('b@example.com', 'StrongPass1', 'B'));

        // 正常更新
        $updated = $this->service->updateUser($u1->id, new UpdateUserCommand(name: 'A-san', email: 'a2@example.com'));
        $this->assertSame('A-san', $updated->name);
        $this->assertSame('a2@example.com', $updated->email);

        // メール重複で失敗
        $this->expectException(InvalidArgumentException::class);
        $this->service->updateUser($u1->id, new UpdateUserCommand(email: 'b@example.com'));
    }

    public function test_change_password_success_and_validation(): void
    {
        $created = $this->service->createUser(new CreateUserCommand('pwd@example.com', 'OldPassword1', 'P'));
        $entity = $this->repo->requireById(UserId::fromString($created->id));
        $this->assertTrue($entity->verifyPassword('OldPassword1'));

        $this->service->changePassword(new ChangePasswordCommand(
            userId: $created->id,
            currentPassword: 'OldPassword1',
            newPassword: 'NewPassword2'
        ));

        $entity = $this->repo->requireById(UserId::fromString($created->id));
        $this->assertTrue($entity->verifyPassword('NewPassword2'));
        $this->assertFalse($entity->verifyPassword('OldPassword1'));
    }

    public function test_delete_user_removes_from_repository(): void
    {
        $created = $this->service->createUser(new CreateUserCommand('del@example.com', 'StrongPass1', 'Del'));
        $this->assertCount(1, $this->repo->findAll());

        $this->service->deleteUser($created->id);
        $this->assertCount(0, $this->repo->findAll());
        $this->assertNull($this->service->getUser($created->id));
    }
}
