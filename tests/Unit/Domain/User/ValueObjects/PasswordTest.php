<?php

namespace Tests\Unit\Domain\User\ValueObjects;

use App\Domain\User\ValueObjects\Password;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PasswordTest extends TestCase
{
    /**
     * 有効なパスワードをバリデーションして、ハッシュ化したパスワードとして返すテスト
     */
    public function test_from_plain_text_hashes_and_verifies(): void
    {
        $pwd = Password::fromPlainText('StrongPass1');
        $this->assertTrue($pwd->verify('StrongPass1'));
        $this->assertFalse($pwd->verify('WrongPass'));
        $this->assertNotSame('StrongPass1', (string) $pwd);
    }

    /**
     * 短すぎるパスワードをバリデーションして、InvalidArgumentExceptionをスローするテスト
     */
    public function test_from_plain_text_requires_min_length(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Password::fromPlainText('short');
    }
}
