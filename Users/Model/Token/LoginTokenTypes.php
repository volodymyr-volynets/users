<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Token;

use Object\Data;

class LoginTokenTypes extends Data
{
    public $module_code = 'UM';
    public $title = 'U/M Login Token Types';
    public $column_key = 'um_logintokentype_code';
    public $column_prefix = 'um_logintokentype_';
    public $orderby = [
        'um_logintokentype_order' => SORT_ASC,
    ];

    public $columns = [
        'um_logintokentype_code' => ['name' => 'Type Code', 'domain' => 'group_code'],
        'um_logintokentype_name' => ['name' => 'Name', 'type' => 'text'],
        'um_logintokentype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'BEARER' => ['um_logintokentype_name' => 'Bearer', 'um_logintokentype_order' => 1000],
        'JWT' => ['um_logintokentype_name' => 'JWT', 'um_logintokentype_order' => 2000],
    ];
}
