<?php

namespace Tests\Unit\Domain\User\ValueObjects;

use App\Domain\User\ValueObjects\UserName;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class UserNameTest extends TestCase
{
    /**
     * 全名をトリミングして、文字列として返すテスト
     */
    public function test_from_full_name_trims_and_keeps_value(): void
    {
        $name = UserName::fromFullName('  Jane Doe  ');
        $this->assertSame('Jane Doe', (string) $name);
        $this->assertSame('Jane Doe', $name->toString());
    }

    /**
     * 空の全名をバリデーションして、InvalidArgumentExceptionをスローするテスト
     */
    public function test_from_full_name_rejects_empty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        UserName::fromFullName('   ');
    }

    /**
     * 名前と姓を結合して、表示名として返すテスト
     */
    public function test_from_parts_builds_display_name(): void
    {
        $name = UserName::fromParts('Taro', 'Yamada');
        $this->assertSame('Yamada Taro', (string) $name);
        $this->assertSame('Taro', $name->getFirstName());
        $this->assertSame('Yamada', $name->getLastName());
    }

    /**
     * 名前と姓が空の場合、InvalidArgumentExceptionをスローするテスト
     */
    public function test_from_parts_requires_either_first_or_last(): void
    {
        $this->expectException(InvalidArgumentException::class);
        UserName::fromParts(null, null);
    }
}
