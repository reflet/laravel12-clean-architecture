<?php

declare(strict_types=1);

namespace App\Application\DTOs;

final class UpdateUserDTO
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $email = null,
    ) {
        //
    }
}
