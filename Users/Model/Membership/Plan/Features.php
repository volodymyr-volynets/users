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

class Features extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M Membership Plan Features';
    public $name = 'um_membership_plan_features';
    public $pk = ['um_membershplfeature_tenant_id', 'um_membershplfeature_um_membershplan_code', 'um_membershplfeature_id'];
    public $tenant = true;
    public $orderby = ['um_membershplfeature_order' => SORT_ASC];
    public $limit;
    public $column_prefix = 'um_membershplfeature_';
    public $columns = [
        'um_membershplfeature_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_membershplfeature_um_membershplan_code' => ['name' => 'Plan Code', 'domain' => 'code'],
        'um_membershplfeature_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        'um_membershplfeature_group' => ['name' => 'Group', 'domain' => 'name', 'null' => true],
        'um_membershplfeature_icon' => ['name' => 'Icon', 'domain' => 'icon', 'null' => true],
        'um_membershplfeature_name' => ['name' => 'Name', 'domain' => 'name'],
        'um_membershplfeature_description' => ['name' => 'Description', 'domain' => 'description', 'null' => true],
        'um_membershplfeature_greyed' => ['name' => 'Greyed', 'type' => 'boolean'],
        'um_membershplfeature_order' => ['name' => 'Order', 'domain' => 'order'],
        'um_membershplfeature_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];

    public $constraints = [
        'um_membership_plan_features_pk' => ['type' => 'pk', 'columns' => ['um_membershplfeature_tenant_id', 'um_membershplfeature_um_membershplan_code', 'um_membershplfeature_id']],
        'um_membershplfeature_um_membershplan_code_fk' => [
            'type' => 'fk',
            'columns' => ['um_membershplfeature_tenant_id', 'um_membershplfeature_um_membershplan_code'],
            'foreign_model' => '\Numbers\Users\Users\Model\Membership\Plans',
            'foreign_columns' => ['um_membershplan_tenant_id', 'um_membershplan_code']
        ]
    ];
    public $indexes = [];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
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
