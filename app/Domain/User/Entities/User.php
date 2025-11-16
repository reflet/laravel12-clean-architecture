<?php

declare(strict_types=1);

namespace App\Domain\User\Entities;

use App\Domain\User\ValueObjects\Email;
use App\Domain\User\ValueObjects\Password;
use App\Domain\User\ValueObjects\UserId;
use App\Domain\User\ValueObjects\UserName;
use DateTimeImmutable;
use DateTimeInterface;

class User
{
    /**
     * コンストラクタ
     * 
     * @param UserId $id
     * @param Email $email
     * @param Password $password
     * @param DateTimeImmutable $createdAt
     * @param ?DateTimeImmutable $updatedAt
     * @param ?UserName $name
     * @return void
     */
    private function __construct(
        private readonly UserId $id,
        private Email $email,
        private Password $password,
        private readonly DateTimeImmutable $createdAt,
        private ?DateTimeImmutable $updatedAt,
        private ?UserName $name = null,
    ) {
        //
    }

    /**
     * ユーザーを作成する
     * 
     * @param UserId $id
     * @param Email $email
     * @param Password $password
     * @param ?UserName $name
     * @return self
     */
    public static function create(
        UserId $id,
        Email $email,
        Password $password,
        ?UserName $name = null
    ): self {
        return new self(
            $id,
            $email,
            $password,
            new DateTimeImmutable(),
            null,
            $name
        );
    }

    /**
     * ユーザーを再構築する
     * 
     * @param UserId $id
     * @param Email $email
     * @param Password $password
     * @param DateTimeImmutable $createdAt
     * @param ?DateTimeImmutable $updatedAt
     * @param ?UserName $name
     * @return self
     */
    public static function reconstitute(
        UserId $id,
        Email $email,
        Password $password,
        DateTimeImmutable $createdAt,
        ?DateTimeImmutable $updatedAt,
        ?UserName $name = null
    ): self {
        return new self(
            $id,
            $email,
            $password,
            $createdAt,
            $updatedAt,
            $name
        );
    }

    /**
     * ユーザーIDを取得する
     * 
     * @return UserId
     */
    public function getId(): UserId
    {
        return $this->id;
    }

    /**
     * メールアドレスを取得する
     * 
     * @return Email
     */
    public function getEmail(): Email
    {
        return $this->email;
    }

    /**
     * ユーザー名を取得する
     * 
     * @return ?UserName
     */
    public function getName(): ?UserName
    {
        return $this->name;
    }

    /**
     * パスワードを取得する
     * 
     * @return Password
     */
    public function getPassword(): Password
    {
        return $this->password;
    }

    /**
     * 作成日時を取得する
     * 
     * @return DateTimeInterface
     */
    public function getCreatedAt(): DateTimeInterface
    {
        return $this->createdAt;
    }

    /**
     * 更新日時を取得する
     * 
     * @return ?DateTimeInterface
     */
    public function getUpdatedAt(): ?DateTimeInterface
    {
        return $this->updatedAt;
    }

    /**
     * ユーザー名を更新する
     * 
     * @param ?UserName $name
     * @return void
     */
    public function updateName(?UserName $name): void
    {
        $this->name = $name;
        $this->updatedAt = new DateTimeImmutable();
    }

    /**
     * パスワードを更新する
     * 
     * @param Password $newPassword
     * @return void
     */
    public function changePassword(Password $newPassword): void
    {
        $this->password = $newPassword;
        $this->updatedAt = new DateTimeImmutable();
    }

    /**
     * メールアドレスを更新する
     * 
     * @param Email $newEmail
     * @return void
     */
    public function updateEmail(Email $newEmail): void
    {
        $this->email = $newEmail;
        $this->updatedAt = new DateTimeImmutable();
    }

    /**
     * パスワードを検証する
     * 
     * @param string $plainPassword
     * @return bool
     */
    public function verifyPassword(string $plainPassword): bool
    {
        return $this->password->verify($plainPassword);
    }
}
