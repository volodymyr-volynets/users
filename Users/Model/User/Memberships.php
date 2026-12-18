<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\User;

use Object\Table;

class Memberships extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M User Memberships';
    public $name = 'um_user_memberships';
    public $pk = ['um_usrmembership_tenant_id', 'um_usrmembership_user_id', 'um_usrmembership_um_memberspgroup_code', 'um_usrmembership_um_membershplan_code', 'um_usrmembership_um_membershplprice_id'];
    public $tenant = true;
    public $orderby = [
        'um_usrmembership_inserted_timestamp' => SORT_ASC
    ];
    public $limit;
    public $column_prefix = 'um_usrmembership_';
    public $columns = [
        'um_usrmembership_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_usrmembership_user_id' => ['name' => 'User #', 'domain' => 'user_id'],
        'um_usrmembership_um_memberspgroup_code' => ['name' => 'Group Code', 'domain' => 'code'],
        'um_usrmembership_um_membershplan_code' => ['name' => 'Plan Code', 'domain' => 'code'],
        'um_usrmembership_um_membershplprice_id' => ['name' => 'Plan Detail #', 'domain' => 'detail_id'],
        'um_usrmembership_effective_from' => ['name' => 'Effective From', 'type' => 'date', 'null' => true],
        'um_usrmembership_effective_to' => ['name' => 'Effective To', 'type' => 'date', 'null' => true],
        'um_usrmembership_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'um_user_memberships_pk' => ['type' => 'pk', 'columns' => ['um_usrmembership_tenant_id', 'um_usrmembership_user_id', 'um_usrmembership_um_memberspgroup_code', 'um_usrmembership_um_membershplan_code', 'um_usrmembership_um_membershplprice_id']],
        'um_usrmembership_user_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_usrmembership_tenant_id', 'um_usrmembership_user_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Users',
            'foreign_columns' => ['um_user_tenant_id', 'um_user_id']
        ],
        'um_usrmembership_um_membershplan_code_fk' => [
            'type' => 'fk',
            'columns' => ['um_usrmembership_tenant_id', 'um_usrmembership_um_membershplan_code'],
            'foreign_model' => '\Numbers\Users\Users\Model\Membership\Plans',
            'foreign_columns' => ['um_membershplan_tenant_id', 'um_membershplan_code']
        ],
        'um_usrmembership_um_memberspgroup_code_fk' => [
            'type' => 'fk',
            'columns' => ['um_usrmembership_tenant_id', 'um_usrmembership_um_memberspgroup_code'],
            'foreign_model' => '\Numbers\Users\Users\Model\Membership\Groups',
            'foreign_columns' => ['um_memberspgroup_tenant_id', 'um_memberspgroup_code']
        ],
        'um_usrmembership_um_membershplprice_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_usrmembership_tenant_id', 'um_usrmembership_um_membershplan_code', 'um_usrmembership_um_membershplprice_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Membership\Plan\Prices',
            'foreign_columns' => ['um_membershplprice_tenant_id', 'um_membershplprice_um_membershplan_code', 'um_membershplprice_id']
        ]
    ];
    public $indexes = [];
    public $history = false;
    public $audit = false;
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
        'updated' => true
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
