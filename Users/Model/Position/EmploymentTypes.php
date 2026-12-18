<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Position;

use Object\Data;

class EmploymentTypes extends Data
{
    public $module_code = 'UM';
    public $title = 'U/M Employment Types';
    public $column_key = 'um_positemptype_code';
    public $column_prefix = 'um_positemptype_';
    public $orderby = [
        'um_positemptype_order' => SORT_ASC,
    ];

    public $columns = [
        'um_positemptype_code' => ['name' => 'Type Code', 'domain' => 'group_code'],
        'um_positemptype_name' => ['name' => 'Name', 'type' => 'text'],
        'um_positemptype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'PART_TIME' => ['um_positemptype_name' => 'Part Time', 'um_positemptype_order' => 1000],
        'FULL_TIME' => ['um_positemptype_name' => 'Full Time', 'um_positemptype_order' => 2000],
        'CONTRACT' => ['um_positemptype_name' => 'Contract', 'um_positemptype_order' => 3000],
    ];
}
