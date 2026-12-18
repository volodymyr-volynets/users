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

class Positions extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M User Positions';
    public $name = 'um_user_positions';
    public $pk = ['um_usrpos_tenant_id', 'um_usrpos_user_id', 'um_usrpos_um_position_id'];
    public $tenant = true;
    public $orderby = [
        'um_usrpos_inserted_timestamp' => SORT_ASC
    ];
    public $limit;
    public $column_prefix = 'um_usrpos_';
    public $columns = [
        'um_usrpos_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_usrpos_user_id' => ['name' => 'User #', 'domain' => 'user_id'],
        'um_usrpos_on_sbu_id' => ['name' => 'SBU #', 'domain' => 'sbu_id'],
        'um_usrpos_on_department_id' => ['name' => 'Department #', 'domain' => 'department_id'],
        'um_usrpos_um_position_id' => ['name' => 'Position #', 'domain' => 'position_id'],
        'um_usrpos_primary' => ['name' => 'Primary', 'type' => 'boolean'],
        'um_usrpos_effective_from' => ['name' => 'Effective From', 'type' => 'date'],
        'um_usrpos_effective_to' => ['name' => 'Effective To', 'type' => 'date', 'null' => true],
        'um_usrpos_um_positemptype_code' => ['name' => 'Employment Type', 'domain' => 'group_code', 'null' => true],
        'um_usrpos_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'um_user_positions_pk' => ['type' => 'pk', 'columns' => ['um_usrpos_tenant_id', 'um_usrpos_user_id', 'um_usrpos_um_position_id']],
        'um_usrpos_user_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_usrpos_tenant_id', 'um_usrpos_user_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Users',
            'foreign_columns' => ['um_user_tenant_id', 'um_user_id']
        ],
        'um_usrpos_um_position_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_usrpos_tenant_id', 'um_usrpos_um_position_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Positions',
            'foreign_columns' => ['um_position_tenant_id', 'um_position_id']
        ],
        'um_usrpos_on_department_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_usrpos_tenant_id', 'um_usrpos_on_department_id'],
            'foreign_model' => '\Numbers\Users\Organizations\Model\Departments',
            'foreign_columns' => ['on_department_tenant_id', 'on_department_id']
        ],
        'um_usrpos_on_sbu_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_usrpos_tenant_id', 'um_usrpos_on_sbu_id'],
            'foreign_model' => '\Numbers\Users\Organizations\Model\StrategicBusinessUnits',
            'foreign_columns' => ['on_sbu_tenant_id', 'on_sbu_id']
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
