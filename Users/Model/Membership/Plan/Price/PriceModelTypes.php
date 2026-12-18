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

class PriceModelTypes extends Data
{
    public $module_code = 'UM';
    public $title = 'U/M Membership Price Model Types';
    public $column_key = 'um_memshplprmdltype_code';
    public $column_prefix = 'um_memshplprmdltype_';
    public $orderby = [
        'um_memshplprmdltype_order' => SORT_ASC,
    ];

    public $columns = [
        'um_memshplprmdltype_code' => ['name' => 'Type Code', 'domain' => 'group_code'],
        'um_memshplprmdltype_name' => ['name' => 'Name', 'type' => 'text'],
        'um_memshplprmdltype_order' => ['name' => 'Order', 'domain' => 'order'],
    ];
    public $data = [
        'PER_USER' => ['um_memshplprmdltype_name' => 'Per User', 'um_memshplprmdltype_order' => 1000],
        'FLAT_AMOUNT' => ['um_memshplprmdltype_name' => 'Flat Amount', 'um_memshplprmdltype_order' => 2000],
        'FOR_LIFE' => ['um_memshplprmdltype_name' => 'For Life', 'um_memshplprmdltype_order' => 3000],
        'FOR_FREE' => ['um_memshplprmdltype_name' => 'Free Forever', 'um_memshplprmdltype_order' => 4000],
    ];
}
