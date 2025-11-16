<?php

namespace Tests\Mocks\Infrastructure\User\Repositories;

use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\IUserRepository;
use App\Domain\User\ValueObjects\Email;
use App\Domain\User\ValueObjects\UserId;
use InvalidArgumentException;

class InMemoryUserRepository implements IUserRepository
{
    /** @var array<string, User> */
    private array $store = [];

    public function findById(UserId $id): ?User
    {
        return $this->store[$id->toString()] ?? null;
    }

    public function requireById(UserId $id): User
    {
        $user = $this->findById($id);
        if ($user === null) {
            throw new InvalidArgumentException('User not found');
        }
        return $user;
    }

    public function findByEmail(Email $email): ?User
    {
        foreach ($this->store as $user) {
            if ((string) $user->getEmail() === (string) $email) {
                return $user;
            }
        }
        return null;
    }

    public function save(User $user): void
    {
        $this->store[$user->getId()->toString()] = $user;
    }

    public function delete(UserId $id): void
    {
        unset($this->store[$id->toString()]);
    }

    /** @return User[] */
    public function findAll(): array
    {
        return array_values($this->store);
    }
}


