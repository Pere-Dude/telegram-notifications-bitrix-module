<?php
if (!check_bitrix_sessid()) {
    return;
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

echo CAdminMessage::ShowMessage([
    "MESSAGE" => Loc::getMessage('PRAGMA_TOOLS_INSTALL_SUCCESS'),
    "DETAILS" => Loc::getMessage(
        'PRAGMA_TOOLS_SETTINGS_LINK',
        [
            "#SETTINGS_LINK#" => "/bitrix/admin/settings.php?lang=ru&mid=pragmatools.telegramnotifications&mid_menu=1"
        ]
    ),
    "TYPE" => "OK",
    "HTML" => true
]);
?>

<form action="<?=$APPLICATION->GetCurPage();?>">
    <input type="hidden" name="lang" value="<?=LANG?>">
    <input type="submit" name="" value="<?=Loc::getMessage('PRAGMA_TOOLS_BACK_TO_LIST');?>">
</form>
