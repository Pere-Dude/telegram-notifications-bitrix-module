<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;

Loc::loadMessages(__FILE__);

Class pragmatools_telegramnotifications extends CModule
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

        $APPLICATION->IncludeAdminFile(
            Loc::getMessage('PRAGMA_TOOLS_INSTALL_TITLE'),
            __DIR__ . "/step.php"
        );
    }

    function DoUninstall()
    {
        global $APPLICATION;

        $this->uninstallEvents();
        ModuleManager::unRegisterModule($this->MODULE_ID);

        $APPLICATION->IncludeAdminFile(
            Loc::getMessage('PRAGMA_TOOLS_UNINSTALL_TITLE'),
            __DIR__ . "/unstep.php"
        );
    }
}
