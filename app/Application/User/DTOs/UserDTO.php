<?php

declare(strict_types=1);

namespace App\Application\User\DTOs;

final class UserDTO
{
    public function __construct(
        public readonly string $id,
        public readonly string $email,
        public readonly ?string $name,
        public readonly string $createdAt,
        public readonly ?string $updatedAt,
    ) {
        //
    }
}
