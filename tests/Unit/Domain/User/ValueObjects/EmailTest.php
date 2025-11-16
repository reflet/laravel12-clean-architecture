<?php

namespace Tests\Unit\Domain\User\ValueObjects;

use App\Domain\User\ValueObjects\Email;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase
{
    /**
     * 有効なメールアドレスをバリデーションして、文字列として返すテスト
     */
    public function test_from_string_accepts_valid_email_and_roundtrips(): void
    {
        $email = Email::fromString('user.name+tag@example.com');
        $this->assertSame('user.name+tag@example.com', (string) $email);
        $this->assertTrue($email->equals(Email::fromString('user.name+tag@example.com')));
        $this->assertFalse($email->equals(Email::fromString('other@example.com')));
    }

    /**
     * 無効なメールアドレスをバリデーションして、InvalidArgumentExceptionをスローするテスト
     */
    public function test_from_string_rejects_invalid_email(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Email::fromString('not-an-email');
    }
}
