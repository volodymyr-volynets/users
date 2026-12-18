<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Membership\Plan\Price;

use Object\Data;

class PricePeriodTypes extends Data
{
    public $module_code = 'UM';
    public $title = 'U/M Membership Price Period Types';
    public $column_key = 'um_memshplprpertype_code';
    public $column_prefix = 'um_memshplprpertype_';
    public $orderby = [
        'um_memshplprpertype_order' => SORT_ASC,
    ];

    public $columns = [
        'um_memshplprpertype_code' => ['name' => 'Type Code', 'domain' => 'group_code'],
        'um_memshplprpertype_name' => ['name' => 'Name', 'type' => 'text'],
        'um_memshplprpertype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'MONTHLY' => ['um_memshplprpertype_name' => 'Monthly', 'um_memshplprpertype_order' => 1000],
        'YEARLY' => ['um_memshplprpertype_name' => 'Yearly', 'um_memshplprpertype_order' => 2000],
        'WEEKLY' => ['um_memshplprpertype_name' => 'Weekly', 'um_memshplprpertype_order' => 3000],
        'LIFE' => ['um_memshplprpertype_name' => 'Life', 'um_memshplprpertype_order' => 4000],
    ];
}
