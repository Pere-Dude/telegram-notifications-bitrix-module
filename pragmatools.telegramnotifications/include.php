<?php

use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses(
    'pragmatools.telegramnotifications',
    [
        'Pragmatools\\TelegramNotifications\\Config' => 'lib/Config.php',
        'Pragmatools\\TelegramNotifications\\EventHandler' => 'lib/EventHandler.php',
        'Pragmatools\\TelegramNotifications\\TelegramSender' => 'lib/TelegramSender.php',
        'Pragmatools\\TelegramNotifications\\LogTable' => 'lib/LogTable.php',
    ]
);
