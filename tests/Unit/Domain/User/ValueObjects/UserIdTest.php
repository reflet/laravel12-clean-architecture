<?php

namespace Tests\Unit\Domain\User\ValueObjects;

use App\Domain\User\ValueObjects\UserId;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class UserIdTest extends TestCase
{
    /**
     * ユニークなIDを生成して、文字列として返すテスト
     */
    public function test_generate_produces_unique_ids_and_to_string_roundtrips(): void
    {
        $a = UserId::generate();
        $b = UserId::generate();
        $this->assertNotSame((string) $a, (string) $b);
        $this->assertTrue($a->equals(UserId::fromString((string) $a)));
    }

    /**
     * 無効なUUIDをバリデーションして、InvalidArgumentExceptionをスローするテスト
     */
    public function test_from_string_rejects_invalid_uuid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        UserId::fromString('not-a-uuid');
    }
}
