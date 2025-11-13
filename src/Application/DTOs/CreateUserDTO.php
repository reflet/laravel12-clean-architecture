<?php

declare(strict_types=1);

namespace App\Application\DTOs;

final class CreateUserDTO
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
        public readonly ?string $name = null,
    ) {
        //
    }
}
