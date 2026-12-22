<?php

namespace Pragmatools\TelegramNotifications;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;

Loc::loadMessages(__FILE__);

class EventHandler
{
    private const MODULE_ID = 'pragmatools.telegramnotifications';

    /**
     * Точка входа для уведомлений, проверяем настройки и рассылаем уведомление
     *
     * @param string $eventCode Код события(ключ из конфига)
     * @param string $message Текст сообщения(HTML)
     * @return void
     */
    private static function handle(string $eventCode, string $message): void
    {
        //Проверка активности события
        $enabled = Option::get(self::MODULE_ID, 'enabled_events', '');

        if (!isset($eventChatIds)) {
            $enabled = [];
        } else {
            $enabled = Json::decode($enabled);
        }

        if (!in_array($eventCode, $enabled, true)) {
            return;
        }

        //Получатели для этого события
        $allChatIds = Option::get(self::MODULE_ID, 'event_chat_ids', '');
        
        if (!isset($allChatIds)) {
            $allChatIds = [];
        } else {
            $allChatIds = Json::decode($allChatIds);
        }

        $chatIds = $allChatIds[$eventCode] ?? [];
        if (empty($chatIds)) {
            return;
        }

        //Отправляем каждому получателю, ошибка одного не прерывает остальных
        foreach ($chatIds as $chatId) {
            TelegramSender::send((string)$chatId, $message, $eventCode);
        }
    }

    /**
     * OnAfterOrderAdd: новый заказ.
     * Сигнатура события sale: OnAfterOrderAdd($orderId).
     */
    public static function onOrderAdd($orderId): void
    {
        $orderId = (int)$orderId;
        $message = Loc::getMessage('PRAGMA_TOOLS_MSG_ORDER_ADD', [
            '#ID#' => $orderId,
        ]);

        self::handle('OnAfterOrderAdd', $message);
    }

    /**
     * OnBeforeUserAdd: новый пользователь.
     * Сигнатура события main: OnBeforeUserAdd(&$arFields).
     */
    public static function onUserAdd(&$arFields): void
    {
        $email = is_array($arFields) ? ($arFields['EMAIL'] ?? '') : '';
        $login = is_array($arFields) ? ($arFields['LOGIN'] ?? '') : '';

        $message = Loc::getMessage('PRAGMA_TOOLS_MSG_USER_ADD', [
            '#LOGIN#' => $login,
            '#EMAIL#' => $email,
        ]);

        self::handle('OnBeforeUserAdd', $message);
    }

    /**
     * TEST_EVENT: тестовое событие (вызывается вручную).
     */
    public static function onTestEvent(): void
    {
        $message = Loc::getMessage('PRAGMA_TOOLS_MSG_TEST');
        self::handle('TEST_EVENT', $message);
    }
}
