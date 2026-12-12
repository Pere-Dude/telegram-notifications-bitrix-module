<?php

if (!check_bitrix_sessid()) {
    return;
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);


echo CAdminMessage::ShowNote(Loc::getMessage('PRAGMA_TOOLS_UNINSTALL_SUCCESS'));
?>

<form action="<?= $APPLICATION->GetCurPage() ?>">
    <input type="hidden" name="lang" value="<?= LANG ?>">
    <input type="submit" name="" value="<?=Loc::getMessage('PRAGMA_TOOLS_BACK_TO_LIST');?>">
</form>
