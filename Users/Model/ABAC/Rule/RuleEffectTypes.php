<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\ABAC\Rule;

use Object\Data;

class RuleEffectTypes extends Data
{
    public $module_code = 'UM';
    public $title = 'U/M Rule Effect Types';
    public $column_key = 'um_abacrulefftype_code';
    public $column_prefix = 'um_abacrulefftype_';
    public $orderby = [
        'um_abacrulefftype_order' => SORT_ASC,
    ];

    public $columns = [
        'um_abacrulefftype_code' => ['name' => 'Effect Code', 'domain' => 'effect'],
        'um_abacrulefftype_name' => ['name' => 'Name', 'type' => 'text'],
        'um_abacrulefftype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'ALLOW' => ['um_abacrulefftype_name' => 'Allow', 'um_abacrulefftype_order' => 1000],
        'DENY' => ['um_abacrulefftype_name' => 'Deny', 'um_abacrulefftype_order' => 2000],
        'UPGRADE' => ['um_abacrulefftype_name' => 'Upgrade', 'um_abacrulefftype_order' => 3000],
        'DOWNGRADE' => ['um_abacrulefftype_name' => 'Downgrade', 'um_abacrulefftype_order' => 4000],
    ];
}
