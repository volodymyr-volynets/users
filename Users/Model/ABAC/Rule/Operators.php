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

class Operators extends Data
{
    public $module_code = 'UM';
    public $title = 'U/M ABAC Rule Operators';
    public $column_key = 'um_abacruloper_code';
    public $column_prefix = 'um_abacruloper_';
    public $orderby = [
        'um_abacruloper_order' => SORT_ASC,
    ];
    public $columns = [
        'um_abacruloper_code' => ['name' => 'Operator', 'domain' => 'type_code'],
        'um_abacruloper_name' => ['name' => 'Name', 'type' => 'text'],
        'um_abacruloper_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'AND' => ['um_abacruloper_name' => 'AND', 'um_abacruloper_order' => 1000],
        'OR' => ['um_abacruloper_name' => 'OR', 'um_abacruloper_order' => 2000],
        'AND NOT' => ['um_abacruloper_name' => 'AND NOT', 'um_abacruloper_order' => 3000],
        'OR NOT' => ['um_abacruloper_name' => 'OR NOT', 'um_abacruloper_order' => 4000],
    ];
}
