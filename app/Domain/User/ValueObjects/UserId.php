<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObjects;

use Exception;
use InvalidArgumentException;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

final class UserId
{
    /**
     * コンストラクタ
     * 
     * @param UuidInterface $value
     */
    private function __construct(
        private readonly UuidInterface $value
    ) {
        //
    }

    /**
     * ユーザーIDを生成する (UUIDを新規作成する場合)
     * 
     * @return self
     */
    public static function generate(): self
    {
        // UUIDを新規作成する
        return new self(Uuid::uuid4());
    }

    /**
     * ユーザーIDを文字列から生成する (UUIDを再構築する場合)
     * 
     * @param string $id
     * @return self
     */
    public static function fromString(string $id): self
    {
        try {
            // UUIDを再構築する
            // ※ fromString() は、指定された文字列が有効な UUID 形式であるかをチェックして、それを UuidInterface オブジェクトに変換します。
            // ※ 文字列が有効な UUID 形式でない場合は、InvalidArgumentException がスローされます
            return new self(Uuid::fromString($id));
        } catch (Exception $e) {
            throw new InvalidArgumentException("Invalid user ID: {$id}");
        }
    }

    /**
     * 文字列に変換する
     * 
     * @return string
     */
    public function toString(): string
    {
        return $this->value->toString();
    }

    /**
     * 文字列に変換する
     * 
     * @return string
     */
    public function __toString(): string
    {
        return $this->value->toString();
    }

    /**
     * 等しいかチェックする
     * 
     * @return string
     */
    public function equals(UserId $other): bool
    {
        return $this->value->equals($other->value);
    }
}
