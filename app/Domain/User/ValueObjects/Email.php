<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObjects;

use InvalidArgumentException;

final class Email
{
    /**
     * コンストラクタ
     * 
     * @param string $value
     * @throws InvalidArgumentException
     */
    private function __construct(
        private readonly string $value
    ) {
        // メールアドレスの形式チェック
        // ※ 指定された文字列が RFC ベースのメールアドレス形式を満たしているか？
        //
        //   「ユーザー名にドットを含む」アドレス（例: taro.suzuki@example.jp）も、以下の条件を満たしていれば有効として通す。
        //   ・ ローカル部（@の前）の先頭や末尾にドットがない
        //   ・ ドットが連続していない (.. は不可)
        //
        if (!filter_var($this->value, FILTER_VALIDATE_EMAIL)) {
            // メールアドレスの形式が不正な場合はエラーを返す
            throw new InvalidArgumentException("Invalid email address: {$this->value} (RFC ベースのメールアドレス形式を満たしていません)");
        }
    }

    /**
     * メールアドレスを文字列から作成する
     * 
     * @param string $email
     * @return self
     */
    public static function fromString(string $email): self
    {
        return new self($email);
    }

    /**
     * 文字列に変換する
     * 
     * @return string
     */
    public function toString(): string
    {
        return $this->value;
    }

    /**
     * 文字列に変換する
     * 
     * @return string
     */
    public function __toString(): string
    {
        return $this->value;
    }

    /**
     * 等しいかチェックする
     * 
     * @param Email $other
     * @return bool
     */
    public function equals(Email $other): bool
    {
        return $this->value === $other->value;
    }
}
