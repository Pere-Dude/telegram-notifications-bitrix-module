<?php

namespace Pragmatools\TelegramNotifications;

class Config
{
    private static ?array $events = null;

    public static function getEvents(): array
    {
        if (self::$events === null) {
            self::$events = require __DIR__ . '/../config-events.php';
        }
        return self::$events;
    }
}
