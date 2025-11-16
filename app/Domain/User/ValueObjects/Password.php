<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObjects;

use InvalidArgumentException;

final class Password
{
    /**
     * コンストラクタ
     * 
     * @param string $hash
     */
    private function __construct(
        private readonly string $hash
    ) {
        //
    }

    /**
     * 平文パスワードをハッシュ化する
     * 
     * @param string $plainPassword
     * @param int $cost
     * @return self
     */
    public static function fromPlainText(string $plainPassword, int $cost = 12): self
    {
        // 文字数チェック (最低8文字)
        if (strlen($plainPassword) < 8) {
            // パスワードが8文字未満の場合はエラーを返す
            throw new InvalidArgumentException("Password must be at least 8 characters long");
        }

        // ハッシュ化
        $hash = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => $cost]);
        if ($hash === false) {
            // ハッシュ化に失敗した場合はエラーを返す
            throw new InvalidArgumentException("Failed to hash password");
        }

        return new self($hash);
    }

    /**
     * ハッシュ化されたパスワードを作成する
     * 
     * @param string $hash
     * @return self
     */
    public static function fromHash(string $hash): self
    {
        return new self($hash);
    }

    /**
     * パスワードを検証する
     * 
     * @param string $plainPassword
     * @return bool
     */
    public function verify(string $plainPassword): bool
    {
        return password_verify($plainPassword, $this->hash);
    }

    /**
     * 文字列に変換する
     * 
     * @return string
     */
    public function toString(): string
    {
        return $this->hash;
    }

    /**
     * 文字列に変換する
     * 
     * @return string
     */
    public function __toString(): string
    {
        return $this->hash;
    }
}
