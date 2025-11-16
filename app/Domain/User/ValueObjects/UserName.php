<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObjects;

use InvalidArgumentException;

final class UserName
{
    /**
     * コンストラクタ
     * 
     * @param string|null $firstName
     * @param string|null $lastName
     * @param string $displayName
     */
    private function __construct(
        private readonly ?string $firstName,
        private readonly ?string $lastName,
        private readonly string $displayName,
    ) {
        //
    }

    /**
     * ユーザー名を作成する
     * 
     * @param string $fullName
     * @return self
     */
    public static function fromFullName(string $fullName): self
    {
        $trimmed = trim($fullName);

        if ($trimmed === '') {
            throw new InvalidArgumentException('User name cannot be empty.');
        }

        return new self(null, null, $trimmed);
    }

    /**
     * ユーザー名を作成する (名前と姓を指定する場合)
     * 
     * @param string $firstName
     * @param string $lastName
     * @return self
     */
    public static function fromParts(?string $firstName, ?string $lastName): self
    {
        $first = self::normalize($firstName);
        $last = self::normalize($lastName);
        if ($first === null && $last === null) {
            // 名前または姓が提供されていない場合はエラーを返す
            throw new InvalidArgumentException('Either first name or last name must be provided.');
        }

        $parts = array_filter([$last, $first], static fn (?string $part) => $part !== null && $part !== '');
        $displayName = implode(' ', $parts);

        return new self($first, $last, $displayName);
    }

    /**
     * ユーザー名を取得する
     * 
     * @return string|null
     */
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    /**
     * ユーザー名を取得する
     *  
     * @return string|null
     */
    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    /**
     * ユーザー名を取得する
     * 
     * @return string
     */
    public function getFullName(): string
    {
        return $this->displayName;
    }

    /**
     * 文字列に変換する
     * 
     * @return string
     */
    public function toString(): string
    {
        return $this->displayName;
    }

    /**
     * 文字列に変換する
     * 
     * @return string
     */
    public function __toString(): string
    {
        return $this->displayName;
    }

    /**
     * 正規化する
     * 
     * @param string|null $value
     * @return string|null
     */
    private static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}

