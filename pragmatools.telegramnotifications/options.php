<?php
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Loader;
use Pragmatools\TelegramNotifications\Config;

Loc::loadMessages(__FILE__);

$module_id = 'pragmatools.telegramnotifications';

if ($APPLICATION->GetGroupRight($module_id) < "W") {
    $APPLICATION->AuthForm(Loc::getMessage("PRAGMA_TOOLS_ACCESS_DENIED"));
}

Loader::includeModule($module_id);
$availableEvents = Config::getEvents();
$request = \Bitrix\Main\Context::getCurrent()->getRequest();

//Сохранение настроек
if ($request->isPost() && check_bitrix_sessid() && $request->getPost('save')) {
    Option::set($module_id, 'telegram_token', trim((string)$request->getPost('telegram_token')));

    //Доступные события
    $enabled = $request->getPost('enabled_events');
    if (!is_array($enabled)) {
        $enabled = [];
    }
    $enabled = array_values(array_intersect(array_keys($availableEvents), $enabled));
    Option::set($module_id, 'enabled_events', $enabled);

    //Chat ID по событиям
    $rawChatIds = $request->getPost('event_chat_ids');
    if (!is_array($rawChatIds)) {
        $rawChatIds = [];
    }

    $eventChatIds = [];
    foreach ($availableEvents as $code => $meta) {
        $value = trim((string)($rawChatIds[$code] ?? ''));
        if ($value === '') {
            continue;
        }

        $ids = array_filter(
            array_map('trim', explode(',', $value)),
            static fn($v) => $v !== ''
        );
        
        $ids = array_filter(
            $ids,
            static fn($v) => preg_match('/^(-?\d+|@[A-Za-z0-9_]{5,})$/', $v)
        );

        if (!empty($ids)) {
            $eventChatIds[$code] = array_values(array_unique($ids));
        }
    }
    Option::set($module_id, 'event_chat_ids', $eventChatIds);
}

//Текущие значения
$token = Option::get($module_id, 'telegram_token', '');
$enabled = Option::get($module_id, 'enabled_events', []);
if (!is_array($enabled)) {
    $enabled = [];
}
$eventChatIds = Option::get($module_id, 'event_chat_ids', []);
if (!is_array($eventChatIds)) {
    $eventChatIds = [];
}

//Вкладки
$tabControl = new CAdminTabControl("tabControl", [
    [
        "DIV" => "edit1",
        "TAB" => Loc::getMessage("PRAGMA_TOOLS_TAB_CONNECTION"),
        "TITLE" => Loc::getMessage("PRAGMA_TOOLS_TAB_CONNECTION_TITLE"),
    ],
    [
        "DIV" => "edit2",
        "TAB" => Loc::getMessage("PRAGMA_TOOLS_TAB_EVENTS"),
        "TITLE" => Loc::getMessage("PRAGMA_TOOLS_TAB_EVENTS_TITLE"),
    ],
]);
?>

<form method="post" action="<?=$APPLICATION->GetCurPage()?>?mid=<?=htmlspecialchars($module_id)?>&lang=<?=LANGUAGE_ID?>">
    <?= bitrix_sessid_post()?>
    <?php $tabControl->Begin();?>

    <?php $tabControl->BeginNextTab();?>

    <tr>
        <td width="40%">
            <?=Loc::getMessage('PRAGMA_TOOLS_TOKEN')?>:
        </td>

        <td width="60%">
            <input type="text" name="telegram_token" size="50" value="<?= htmlspecialchars($token) ?>">
            <div class="adm-info-message">
                <?= Loc::getMessage('PRAGMA_TOOLS_TOKEN_HINT') ?>
            </div>
        </td>
    </tr>

    <?php $tabControl->BeginNextTab(); ?>
    <tr>
        <td colspan="2">
            <table class="internal" width="100%">
                <tr class="heading">
                    <td width="30%">
                        <?= Loc::getMessage('PRAGMA_TOOLS_EVENT')?>
                    </td>
                    <td width="15%" style="text-align:center">
                        <?= Loc::getMessage('PRAGMA_TOOLS_ACTIVE')?>
                    </td>
                    <td width="55%">
                        <?= Loc::getMessage('PRAGMA_TOOLS_CHAT_ID')?>
                    </td>
                </tr>

                <?php foreach ($availableEvents as $code => $meta):
                    $isEnabled = in_array($code, $enabled, true);
                    $idsString = implode(', ', $eventChatIds[$code] ?? []);
                ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($meta['label']) ?><br>
                            <small style="color:#888">
                                <?= htmlspecialchars($code)?>
                            </small>
                        </td>
                        <td style="text-align:center">
                            <input type="checkbox"
                                name="enabled_events[]"
                                value="<?= htmlspecialchars($code) ?>"
                                <?= $isEnabled ? 'checked' : '' ?>>
                        </td>
                        <td>
                            <input type="text"
                                name="event_chat_ids[<?= htmlspecialchars($code) ?>]"
                                size="40"
                                value="<?= htmlspecialchars($idsString) ?>"
                                placeholder="123456789, 123456789">
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <div class="adm-info-message"><?= Loc::getMessage('PRAGMA_TOOLS_EVENTS_HINT') ?></div>
        </td>
    </tr>

    <?php $tabControl->Buttons(); ?>
    <input type="submit" name="save" value="<?= Loc::getMessage('PRAGMA_TOOLS_SAVE') ?>" class="adm-btn-save">
    <?php $tabControl->End(); ?>
</form>
