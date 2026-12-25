<?php

namespace Pragmatools\TelegramNotifications;

use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;
use Bitrix\Currency\CurrencyManager;

Loader::includeModule('currency');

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

        if (!is_string($enabled) || $enabled === '') {
            $enabled = [];
        } else {
            $enabled = Json::decode($enabled);
        }

        if (!is_array($enabled)) {
            $enabled = [];
        }

        if (!in_array($eventCode, $enabled, true)) {
            return;
        }

        //Получатели для этого события
        $allChatIds = Option::get(self::MODULE_ID, 'event_chat_ids', '');
        if (!is_string($allChatIds) || $allChatIds === '') {
            $allChatIds = [];
        } else {
            $allChatIds = Json::decode($allChatIds);
        }
        
        if (!is_array($allChatIds)) {
            $allChatIds = [];
        }

        //Отправляем каждому получателю, ошибка одного не прерывает остальных
        if (!empty($allChatIds[$eventCode]) && is_array($allChatIds[$eventCode])) {
            foreach($allChatIds[$eventCode] as $chatId) {
                TelegramSender::send((string)$chatId, $message, $eventCode);
            }
        }
    }

    /**
     * OnSaleOrderSaved: новый заказ.
     * Сигнатура события sale: OnSaleOrderSaved
     */
    public static function onOrderAdd($order, $isNew): void
    {
        if (!$isNew) {
            return;
        }
        
        $items = [];
        $orderId = $order->getId();

        $currencySymbols = CurrencyManager::getSymbolList();
        $currencyCode = $order->getCurrency();
        $symbol = $currencySymbols[$currencyCode] ?? $currencyCode;

        foreach ($order->getBasket() as $item) {
            $items[] = sprintf(
                "- %s X %d - %s",
                $item->getField('NAME'),
                $item->getQuantity(),
                \Bitrix\Sale\PriceMaths::roundPrecision($item->getPrice() * $item->getQuantity()) . ' ' . $symbol
            );
        }

        $total = \Bitrix\Sale\PriceMaths::roundPrecision($order->getPrice());

        $message = Loc::getMessage('PRAGMA_TOOLS_MSG_ORDER_ADD', [
            '#ID#'    => $orderId,
            '#ITEMS#' => implode("\n", $items),
            '#TOTAL#' => $total . ' ' . $symbol,
        ]);

        self::handle('OnSaleOrderSaved', $message);
    }

    /**
     * OnBeforeUserAdd: новый пользователь.
     * Сигнатура события main: OnBeforeUserAdd(&$arFields).
     */
    public static function onUserAdd(&$arFields): void
    {
        $email = is_array($arFields) ? ($arFields['EMAIL'] ?? '') : '';
        $login = is_array($arFields) ? ($arFields['LOGIN'] ?? '') : '';
        $name = trim(($arFields['NAME'] ?? '') . ' ' . ($arFields['LAST_NAME'] ?? ''));

        $message = Loc::getMessage('PRAGMA_TOOLS_MSG_USER_ADD', [
            '#NAME#'  => $name ?: $login,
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
