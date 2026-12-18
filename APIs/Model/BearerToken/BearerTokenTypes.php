<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\APIs\Model\BearerToken;

use Object\Data;

class BearerTokenTypes extends Data
{
    public $module_code = 'A3';
    public $title = 'A/3 Bearer Token Types';
    public $column_key = 'a3_beartoktype_code';
    public $column_prefix = 'a3_beartoktype_';
    public $orderby = [
        'a3_beartoktype_order' => SORT_ASC,
    ];

    public $columns = [
        'a3_beartoktype_code' => ['name' => 'Type Code', 'domain' => 'group_code'],
        'a3_beartoktype_name' => ['name' => 'Name', 'type' => 'text'],
        'a3_beartoktype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'AUTH' => ['a3_beartoktype_name' => 'Auth', 'a3_beartoktype_order' => 1000],
        'REFRESH' => ['a3_beartoktype_name' => 'Refresh', 'a3_beartoktype_order' => 2000],
    ];
}
