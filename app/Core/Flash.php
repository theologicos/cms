<?php

declare(strict_types=1);

namespace App\Core;

final class Flash
{
    public static function success(string $message): void
    {
        self::add('success', $message);
    }

    public static function error(string $message): void
    {
        self::add('error', $message);
    }

    public static function info(string $message): void
    {
        self::add('info', $message);
    }

    private static function add(string $type, string $message): void
    {
        $items = Session::get('_flash', []);
        if (!is_array($items)) {
            $items = [];
        }
        $items[] = ['type' => $type, 'message' => $message];
        Session::set('_flash', $items);
    }

    /** @return array<int, array{type: string, message: string}> */
    public static function pull(): array
    {
        $items = Session::pull('_flash', []);
        return is_array($items) ? $items : [];
    }
}
