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

class PriceDiscountTypes extends Data
{
    public $module_code = 'UM';
    public $title = 'U/M Membership Price Model Types';
    public $column_key = 'um_memshplprdistype_code';
    public $column_prefix = 'um_memshplprdistype_';
    public $orderby = [
        'um_memshplprdistype_order' => SORT_ASC,
    ];

    public $columns = [
        'um_memshplprdistype_code' => ['name' => 'Type Code', 'domain' => 'group_code'],
        'um_memshplprdistype_name' => ['name' => 'Name', 'type' => 'text'],
        'um_memshplprdistype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'YEARS' => ['um_memshplprdistype_name' => 'For Year', 'um_memshplprdistype_order' => 500],
        'MONTHS' => ['um_memshplprdistype_name' => 'For Months', 'um_memshplprdistype_order' => 1000],
        'WEEKS' => ['um_memshplprdistype_name' => 'For Weeks', 'um_memshplprdistype_order' => 2000],
        'DAYS' => ['um_memshplprdistype_name' => 'For Days', 'um_memshplprdistype_order' => 3000],
        'NONE' => ['um_memshplprdistype_name' => 'No Discount', 'um_memshplprdistype_order' => 4000],
    ];
}
