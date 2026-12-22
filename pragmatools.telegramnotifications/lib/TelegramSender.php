<?php
namespace Pragmatools\TelegramNotifications;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Web\HttpClient;
use Bitrix\Main\Web\Json;
use Bitrix\Main\Localization\Loc;
use Pragmatools\TelegramNotifications\LogTable;

Loc::loadMessages(__FILE__);

class TelegramSender
{
    private const API_URL = 'https://api.telegram.org/bot%s/sendMessage';
    private const TIMEOUT = 10;

    /**
     * Отправляет сообщение в один чат
     *
     * @param string $chatId Chat ID или @username канала
     * @param string $text Текст сообщения(HTML)
     * @param string $eventCode Код события для логирования
     * @return bool true при успехе или false при любой ошибке
     */
    public static function send(string $chatId, string $text, string $eventCode = ''): bool
    {
        $token = (string)Option::get('pragmatools.telegramnotifications', 'telegram_token', '');
        if ($token === '') {
            self::log($eventCode, $chatId, $text, 'error', 'Token is empty');
            return false;
        }

        $url = sprintf(self::API_URL, $token);

        $http = new HttpClient();
        $http->setTimeout(self::TIMEOUT);
        $response = $http->post($url, [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => 'true',
        ]);

        $status = $http->getStatus();

        // Сетевая ошибка или таймаут
        if ($response === false || $status === 0) {
            $error = $http->getError() ? implode('; ', $http->getError()) : 'Network error';
            self::log($eventCode, $chatId, $text, 'error', $error);
            return false;
        }

        // Разбор JSON
        try {
            $data = Json::decode($response);
        } catch (\Throwable $e) {
            self::log($eventCode, $chatId, $text, 'error', 'Invalid JSON: ' . $e->getMessage());
            return false;
        }

        //Telegram вернул ok: false (например 403 - бот заблокирован)
        if (empty($data['ok'])) {
            $description = $data['description'] ?? ('HTTP ' . $status);
            self::log($eventCode, $chatId, $text, 'error', $description);
            return false;
        }

        self::log($eventCode, $chatId, $text, 'success', null);
        return true;
    }

    /**
     * Запись в ORM таблицу логов.
     */
    private static function log(string $eventCode, string $chatId, string $text, string $status, ?string $errorText): void
    {
        try {
            LogTable::add([
                'EVENT_CODE' => $eventCode ?: '-',
                'CHAT_ID'    => $chatId,
                'MESSAGE'    => $text,
                'STATUS'     => $status,
                'ERROR_TEXT' => $errorText,
            ]);
        } catch (\Throwable $e) {
            \Bitrix\Main\Diag\Debug::writeToFile(
                'Log write failed: ' . $e->getMessage(),
                '',
                '/bitrix/tmp/telegramnotify.log'
            );
        }
    }
}
