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

class PositionLevels extends Data
{
    public $module_code = 'UM';
    public $title = 'U/M Position Levels';
    public $column_key = 'um_positlevel_code';
    public $column_prefix = 'um_positlevel_';
    public $orderby = [
        'um_positlevel_order' => SORT_ASC,
    ];
    public $options_map = [
        'um_positlevel_name' => 'name',
        'um_positlevel_code' => 'name',
    ];

    public $columns = [
        'um_positlevel_code' => ['name' => 'Level Code', 'domain' => 'group_code'],
        'um_positlevel_name' => ['name' => 'Name', 'type' => 'text'],
        'um_positlevel_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'L1' => ['um_positlevel_name' => 'Entry', 'um_positlevel_order' => 1000],
        'L2' => ['um_positlevel_name' => 'Junior', 'um_positlevel_order' => 2000],
        'L3' => ['um_positlevel_name' => 'Intermediate', 'um_positlevel_order' => 3000],
        'L4' => ['um_positlevel_name' => 'Senior', 'um_positlevel_order' => 4000],
        'L5' => ['um_positlevel_name' => 'Lead', 'um_positlevel_order' => 5000],
        'L6' => ['um_positlevel_name' => 'Manager', 'um_positlevel_order' => 6000],
        'L7' => ['um_positlevel_name' => 'Director', 'um_positlevel_order' => 7000],
        'L8' => ['um_positlevel_name' => 'Executive', 'um_positlevel_order' => 8000],
    ];
}
