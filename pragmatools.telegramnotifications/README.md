# Pragmatools: Уведомления Telegram

Модуль для 1С-Битрикс, который отправляет уведомления в Telegram при наступлении событий сайта. Поддерживает несколько получателей на каждое событие (личные чаты, группы, каналы).

**Возможности**

    - Отправка уведомлений по событиям Bitrix(на текущий момент только OnBeforeUserAdd, OnSaleOrderSaved)

    - Несколько получателей на каждое событие(через запятую)

    - Поддержка личных чатов, групп, публичных и приватных каналов

    - Логирование всех отправок в ORM-таблицу

    - Страница настроек в админке с выбором событий и получателей

    - Кнопка «Отправить тестовое сообщение» для проверки токена и chat_id

**Установка**

    Скопировать папку модуля в /local/modules/pragmatools.telegramnotifications/

    В админке Bitrix: Настройки → Настройки модулей → Pragmatools: Уведомления Telegram → Установить

    Перейти в настройки модуля, заполнить:

        Токен бота — получить у @BotFather

        События — отметить нужные, указать Chat ID(через запятую)

**Как получить Chat ID**

    Отправить сообщение боту (или добавить бота в группу/канал и отправить там сообщение)

    Открыть в браузере: https://api.telegram.org/bot<ТОКЕН>/getUpdates

    Найти "chat":{"id": ...} — это и есть Chat ID

    Для публичного канала можно указать @username вместо числового ID.

**Как добавить новое событие**

    В config-events.php добавить запись:
    php

    'OnAfterSomeEvent' => [
        'label'   => Loc::getMessage('PRAGMA_TOOLS_EVENT_SOME') ?: 'Название',
        'module'  => 'sale',
        'handler' => 'onSomeEvent',
    ],

    В lang/ru/events.php добавить фразу PRAGMA_TOOLS_EVENT_SOME

    В lib/EventHandler.php добавить метод onSomeEvent(...), который формирует текст и вызывает self::handle('OnAfterSomeEvent', $message)

    В lang/ru/lib/EventHandler.php добавить текст сообщения

    Переустановить модуль (удалить → установить) — обработчик зарегистрируется в БД

**Важные нюансы**

    Регистрация обработчиков происходит при установке модуля через EventManager::registerEventHandlerCompatible() и сохраняется в таблице b_module_to_module. Изменение config-events.php без переустановки модуля не обновит записи в БД.

    Сигнатура обработчика должна соответствовать событию Bitrix. Для OnBeforeUserAdd — onUserAdd(&$arFields), для OnSaleOrderSaved — onOrderAdd($order, $isNew).

    Проверка enabled_events происходит в EventHandler::handle(). Если событие не отмечено галочкой в настройках — обработчик сразу завершается.

    Тестовая кнопка вызывает TelegramSender напрямую, минуя handle(). Поэтому она работает даже без галочки TEST_EVENT (но chat_id для TEST_EVENT должен быть заполнен).

    Логи хранятся в таблице pragmatools_telegramnotifications_log. Смотреть через админку: /bitrix/admin/perfmon_table.php?table_name=pragmatools_telegramnotifications_log.

**Структура модуля**


    /modules/pragmatools.telegramnotifications/
    - include.php              # Автозагрузка классов
    - config-events.php        # Список событий
    - options.php              # Страница настроек
    - install/                 # Установщик
    - lang/ru/                 # Языковые файлы
    - lib/
    - Config.php               # Доступ к config-events.php
    - EventHandler.php         # Обработчики событий
    - TelegramSender.php       # HTTP-клиент Telegram Bot API
    - LogTable.php             # ORM-таблица логов


**Стек: PHP, 1С-Битрикс (D7 ORM, EventManager, Option), Telegram Bot API.**
