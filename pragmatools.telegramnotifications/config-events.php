<?php

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

return [
    'OnSaleOrderSaved' => [
        'label'   => Loc::getMessage('PRAGMA_TOOLS_EVENT_ORDER_ADD'),
        'module'  => 'sale',
        'handler' => 'onOrderAdd',
    ],
    'OnBeforeUserAdd' => [
        'label'   => Loc::getMessage('PRAGMA_TOOLS_EVENT_USER_ADD'),
        'module'  => 'main',
        'handler' => 'onUserAdd',
    ],
    'TEST_EVENT' => [
        'label'   => Loc::getMessage('PRAGMA_TOOLS_EVENT_TEST'),
        'module'  => 'main',
        'handler' => 'onTestEvent',
    ],
];
