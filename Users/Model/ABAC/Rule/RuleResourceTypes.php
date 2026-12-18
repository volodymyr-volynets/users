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

class RuleResourceTypes extends Data
{
    public $module_code = 'UM';
    public $title = 'U/M ABAC Rule Resource Types';
    public $column_key = 'um_abacrulrestype_code';
    public $column_prefix = 'um_abacrulrestype_';
    public $orderby = [
        'um_abacrulrestype_order' => SORT_ASC,
    ];

    public $columns = [
        'um_abacrulrestype_code' => ['name' => 'Type Code', 'domain' => 'group_code'],
        'um_abacrulrestype_name' => ['name' => 'Name', 'type' => 'text'],
        'um_abacrulrestype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'RESOURCE_INTERNAL' => ['um_abacrulrestype_name' => 'Resource (Internal)', 'um_abacrulrestype_order' => 1000],
        'RESOURCE_EXTERNAL' => ['um_abacrulrestype_name' => 'Resource (External)', 'um_abacrulrestype_order' => 2000],
        'RESOURCE_MANUAL' => ['um_abacrulrestype_name' => 'Resource (Manual)', 'um_abacrulrestype_order' => 3000],
    ];
}
