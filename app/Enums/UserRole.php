<?php

namespace App\Enums;

use Illuminate\Support\Collection;

class UserRole
{
    public const MASTER = 'master';
    public const PLAYER = 'player';

    /**
     * Возвращает название указанного типа пользователя.
     *
     * @param string $type Тип пользователя
     *
     * @return string Лейбл типа пользователя
     */
    public static function getLabel(string $type): string
    {
        return match ($type) {
            self::MASTER => 'Мастер',
            self::PLAYER => 'Игрок',
            default      => 'Неизвестно',
        };
    }

    /**
     * Возвращает все типы пользователей.
     *
     * @return Collection
     */
    public static function getAll(): Collection
    {
        $rawData = [
            [
                'id'   => self::MASTER,
                'name' => 'Мастер'
            ],
            [
                'id'   => self::PLAYER,
                'name' => 'Игрок'
            ],
        ];

        return collect($rawData)->map(fn ($item) => (object) $item);
    }
}
