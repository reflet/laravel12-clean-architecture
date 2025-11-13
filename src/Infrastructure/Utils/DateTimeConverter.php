<?php

declare(strict_types=1);

namespace App\Infrastructure\Utils;

use DateTimeImmutable;
use DateTimeInterface;

final class DateTimeConverter
{
    /**
     * 日時を DateTimeImmutable に変換する
     *
     * @param DateTimeInterface|string $value
     * @return DateTimeImmutable
     */
    public static function toDateTimeImmutable(DateTimeInterface|string $value): DateTimeImmutable
    {
        if ($value instanceof DateTimeImmutable) {
            return $value;
        }

        if ($value instanceof DateTimeInterface) {
            return DateTimeImmutable::createFromInterface($value);
        }

        // 例: データベースのタイムスタンプ文字列を扱う
        return new DateTimeImmutable($value);
    }
}
