<?php
require_once __DIR__ . '/../lib/LogTable.php';

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\EventManager;
use Pragmatools\TelegramNotifications\LogTable;

Loc::loadMessages(__FILE__);

class pragmatools_telegramnotifications extends CModule
{
    public $MODULE_ID = "pragmatools.telegramnotifications";
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;

    function __construct()
    {
        $arModuleVersion = array();
        $path = str_replace("\\", "/", __FILE__);
        $path = substr($path, 0, strlen($path) - strlen("/index.php"));
        include($path."/version.php");

        if (is_array($arModuleVersion) && array_key_exists("VERSION", $arModuleVersion))
        {
            $this->MODULE_VERSION = $arModuleVersion["VERSION"];
            $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        }

        $this->MODULE_NAME = Loc::getMessage('PRAGMA_TOOLS_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('PRAGMA_TOOLS_MODULE_DESC');
    }

    function DoInstall()
    {
        global $APPLICATION;

        ModuleManager::registerModule($this->MODULE_ID);
        $this->installEvents();
        
        $this->installLogTable();

        $APPLICATION->IncludeAdminFile(
            Loc::getMessage('PRAGMA_TOOLS_INSTALL_TITLE'),
            __DIR__ . "/step.php"
        );
    }

    function DoUninstall()
    {
        global $APPLICATION;

        $this->uninstallLogTable();

        $this->uninstallEvents();
        ModuleManager::unRegisterModule($this->MODULE_ID);

        $APPLICATION->IncludeAdminFile(
            Loc::getMessage('PRAGMA_TOOLS_UNINSTALL_TITLE'),
            __DIR__ . "/unstep.php"
        );
    }

    //Список событий из файла конфига со списком событий
    private function getEvents(): array
    {
        return require __DIR__ . '/../config-events.php';
    }

    //Регистрация обработчиков для всех событий из списка
    function installEvents(): void
    {
        $eventManager = EventManager::getInstance();
        foreach ($this->getEvents() as $code => $meta) {
            $eventManager->registerEventHandlerCompatible(
                $meta['module'],
                $code,
                $this->MODULE_ID,
                'Pragmatools\\TelegramNotifications\\EventHandler',
                $meta['handler']
            );
        }
    }

    function uninstallEvents(): void
    {
        $eventManager = EventManager::getInstance();

        foreach ($this->getEvents() as $code => $meta) {
            $eventManager->unRegisterEventHandler(
                $meta['module'],
                $code,
                $this->MODULE_ID,
                'Pragmatools\\TelegramNotifications\\EventHandler',
                $meta['handler']
            );
        }
    }

    function installLogTable(): void
    {        
        $connection = \Bitrix\Main\Application::getConnection();
        $tableName = LogTable::getTableName();

        if (!$connection->isTableExists($tableName)) {
            LogTable::getEntity()->createDbTable();
        }
    }

    function uninstallLogTable(): void
    {
        $connection = \Bitrix\Main\Application::getConnection();
        $tableName = LogTable::getTableName();

        if ($connection->isTableExists($tableName)) {
            $connection->dropTable($tableName);
        }
    }
}
