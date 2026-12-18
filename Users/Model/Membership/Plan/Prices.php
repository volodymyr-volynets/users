<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Membership\Plan;

use Object\Table;

class Prices extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M Membership Plan Prices';
    public $name = 'um_membership_plan_prices';
    public $pk = ['um_membershplprice_tenant_id', 'um_membershplprice_um_membershplan_code', 'um_membershplprice_id'];
    public $tenant = true;
    public $orderby = ['um_membershplprice_order' => SORT_ASC];
    public $limit;
    public $column_prefix = 'um_membershplprice_';
    public $columns = [
        'um_membershplprice_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_membershplprice_um_membershplan_code' => ['name' => 'Plan Code', 'domain' => 'code'],
        'um_membershplprice_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        'um_membershplprice_um_memshplprpertype_code' => ['name' => 'Period Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PricePeriodTypes'],
        'um_membershplprice_um_memshplprmdltype_code' => ['name' => 'Model Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PriceModelTypes'],
        'um_membershplprice_cy_currency_code' => ['name' => 'Currency Code', 'domain' => 'currency_code'],
        'um_membershplprice_plan_amount' => ['name' => 'Plan Amount', 'domain' => 'amount'],
        'um_membershplprice_order' => ['name' => 'Order', 'domain' => 'order'],
        // discount
        'um_membershplprice_discount_amount' => ['name' => 'Discount Amount', 'domain' => 'amount', 'default' => 0],
        'um_membershplprice_um_memshplprdistype_code' => ['name' => 'Discount Type', 'domain' => 'group_code', 'default' => 'NONE', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PriceDiscountTypes'],
        'um_membershplprice_discount_duration' => ['name' => 'Discount Duration', 'domain' => 'duration', 'default' => 0],
        'um_membershplprice_discount_description' => ['name' => 'Discount Description', 'domain' => 'description', 'null' => true],
        // other
        'um_membershplprice_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];

    public $constraints = [
        'um_membership_plan_prices_pk' => ['type' => 'pk', 'columns' => ['um_membershplprice_tenant_id', 'um_membershplprice_um_membershplan_code', 'um_membershplprice_id']],
        'um_membershplprice_um_membershplan_code_fk' => [
            'type' => 'fk',
            'columns' => ['um_membershplprice_tenant_id', 'um_membershplprice_um_membershplan_code'],
            'foreign_model' => '\Numbers\Users\Users\Model\Membership\Plans',
            'foreign_columns' => ['um_membershplan_tenant_id', 'um_membershplan_code']
        ],
        'um_membershplprice_cy_currency_code_fk' => [
            'type' => 'fk',
            'columns' => ['um_membershplprice_tenant_id', 'um_membershplprice_cy_currency_code'],
            'foreign_model' => '\Numbers\Countries\Currencies\Model\Currencies',
            'foreign_columns' => ['cy_currency_tenant_id', 'cy_currency_code']
        ]
    ];
    public $indexes = [];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = false;
    public $options_map = [
        'um_membershplprice_um_memshplprpertype_code' => ['field' => 'name', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PricePeriodTypes'],
        'um_membershplprice_um_memshplprmdltype_code' => ['field' => 'name', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PriceModelTypes'],
        'um_membershplprice_plan_amount' => ['field' => 'name', 'format' => 'amount', 'format_depends' => ['currency_code' => 'um_membershplprice_cy_currency_code']],
        'um_membershplprice_cy_currency_code' => 'name',
        'um_membershplprice_inactive' => 'inactive',
    ];
    public $options_active = [
        'um_membershplprice_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $who = [
        'inserted' => true,
        'updated' => true,
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
