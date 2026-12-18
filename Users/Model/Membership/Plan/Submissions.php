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

class Submissions extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M Membership Plan Submissions';
    public $name = 'um_membership_plan_submissions';
    public $pk = ['um_membershplsubm_tenant_id', 'um_membershplsubm_id'];
    public $tenant = true;
    public $orderby = ['um_membershplsubm_id' => SORT_DESC];
    public $limit;
    public $column_prefix = 'um_membershplsubm_';
    public $columns = [
        'um_membershplsubm_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_membershplsubm_id' => ['name' => 'Submission', 'domain' => 'submission_id_sequence'],
        'um_membershplsubm_um_user_id' => ['name' => 'User #', 'domain' => 'user_id'],
        // plan details
        'um_membershplsubm_um_membershplan_code' => ['name' => 'Plan Code', 'domain' => 'code'],
        'um_membershplsubm_um_memberspgroup_code' => ['name' => 'Group Code', 'domain' => 'code'],
        'um_membershplsubm_um_membershplprice_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        'um_membershplsubm_um_memshplprpertype_code' => ['name' => 'Period Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PricePeriodTypes'],
        'um_membershplsubm_um_memshplprmdltype_code' => ['name' => 'Model Type', 'domain' => 'group_code', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PriceModelTypes'],
        'um_membershplsubm_cy_currency_code' => ['name' => 'Currency Code', 'domain' => 'currency_code'],
        'um_membershplsubm_plan_amount' => ['name' => 'Plan Amount', 'domain' => 'amount'],
        'um_membershplsubm_order' => ['name' => 'Order', 'domain' => 'order'],
        // discount
        'um_membershplsubm_discount_amount' => ['name' => 'Discount Amount', 'domain' => 'amount', 'default' => 0],
        'um_membershplsubm_um_memshplprdistype_code' => ['name' => 'Discount Type', 'domain' => 'group_code', 'default' => 'NONE', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PriceDiscountTypes'],
        'um_membershplsubm_discount_duration' => ['name' => 'Discount Duration', 'domain' => 'duration', 'default' => 0],
        'um_membershplsubm_discount_description' => ['name' => 'Discount Description', 'domain' => 'description', 'null' => true],
        // dates
        'um_membershplsubm_effective_from' => ['name' => 'Effective From', 'type' => 'date', 'null' => true],
        'um_membershplsubm_effective_to' => ['name' => 'Effective To', 'type' => 'date', 'null' => true],
        // other
        'um_membershplsubm_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];

    public $constraints = [
        'um_membership_plan_submissions_pk' => ['type' => 'pk', 'columns' => ['um_membershplsubm_tenant_id', 'um_membershplsubm_id']],
        'um_membershplsubm_um_membershplan_code_fk' => [
            'type' => 'fk',
            'columns' => ['um_membershplsubm_tenant_id', 'um_membershplsubm_um_membershplan_code'],
            'foreign_model' => '\Numbers\Users\Users\Model\Membership\Plans',
            'foreign_columns' => ['um_membershplan_tenant_id', 'um_membershplan_code']
        ],
        'um_membershplsubm_um_memberspgroup_code_fk' => [
            'type' => 'fk',
            'columns' => ['um_membershplsubm_tenant_id', 'um_membershplsubm_um_memberspgroup_code'],
            'foreign_model' => '\Numbers\Users\Users\Model\Membership\Groups',
            'foreign_columns' => ['um_memberspgroup_tenant_id', 'um_memberspgroup_code']
        ],
        'um_membershplsubm_cy_currency_code_fk' => [
            'type' => 'fk',
            'columns' => ['um_membershplsubm_tenant_id', 'um_membershplsubm_cy_currency_code'],
            'foreign_model' => '\Numbers\Countries\Currencies\Model\Currencies',
            'foreign_columns' => ['cy_currency_tenant_id', 'cy_currency_code']
        ],
        'um_membershplsubm_um_user_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_membershplsubm_tenant_id', 'um_membershplsubm_um_user_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Users',
            'foreign_columns' => ['um_user_tenant_id', 'um_user_id']
        ]
    ];
    public $indexes = [];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = false;
    public $options_map = [];
    public $options_active = [];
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
