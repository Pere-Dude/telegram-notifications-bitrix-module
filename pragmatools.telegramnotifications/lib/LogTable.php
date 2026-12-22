<?php

namespace Pragmatools\TelegramNotifications;

use Bitrix\Main\Entity;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Bitrix\Main\ORM\Fields\TextField;
use Bitrix\Main\Type\DateTime;

class LogTable extends DataManager
{
    public static function getTableName(): string
    {
        return 'pragmatools_telegramnotifications_log';
    }

    public static function getMap(): array
    {
        return [
            new IntegerField(
                'ID',
                [
                    'primary' => true,
                    'autocomplete' => true,
                ]
            ),
            new StringField(
                'EVENT_CODE',
                [
                    'required' => true,
                    'size' => 100,
                ]
            ),
            new StringField(
                'CHAT_ID',
                [
                    'required' => true,
                    'size' => 100,
                ]
            ),
            new TextField(
                'MESSAGE',
                [
                    'required' => false,
                ]
            ),
            new StringField(
                'STATUS',
                [
                    'required' => true,
                    'size' => 20,
                ]
            ),
            new TextField(
                'ERROR_TEXT',
                [
                    'required' => false,
                ]
            ),
            new DatetimeField(
                'CREATED_AT',
                [
                    'required' => true,
                    'default_value' => static fn() => new DateTime(),
                ]
            ),
        ];
    }
}