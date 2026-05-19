<?php

namespace App\Support;

class OrderStatus
{
    public const NEW = 'new';

    public const PROCESSING = 'processing';

    public const DONE = 'done';

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::NEW => 'Новый',
            self::PROCESSING => 'В процессе',
            self::DONE => 'Завершён',
        ];
    }

    public static function label(?string $status): string
    {
        return self::labels()[$status] ?? (string) $status;
    }
}
