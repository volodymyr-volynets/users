<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model;

use Numbers\Users\Users\Model\User\Owner\Types;
use Object\Table;

class Positions extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M Positions';
    public $schema;
    public $name = 'um_positions';
    public $pk = ['um_position_tenant_id', 'um_position_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'um_position_';
    public $columns = [
        'um_position_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_position_id' => ['name' => 'Position #', 'domain' => 'position_id_sequence'],
        'um_position_code' => ['name' => 'Code', 'domain' => 'group_code'],
        'um_position_on_sbu_id' => ['name' => 'SBU #', 'domain' => 'sbu_id'],
        'um_position_on_department_id' => ['name' => 'Department #', 'domain' => 'department_id'],
        'um_position_name' => ['name' => 'Name', 'domain' => 'name'],
        'um_position_weight' => ['name' => 'Weight', 'domain' => 'weight', 'null' => true], // based on this field priorities would be set
        'um_position_sm_secclearlevel_id' => ['name' => 'Clearance Level #', 'domain' => 'clearance_level_id', 'null' => true, 'default' => null],
        'um_position_um_positlevel_code' => ['name' => 'Level Code', 'domain' => 'group_code', 'null' => true, 'options_model' => '\Numbers\Users\Users\Model\Position\PositionLevels'],
        'um_position_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'um_positions_pk' => ['type' => 'pk', 'columns' => ['um_position_tenant_id', 'um_position_id']],
        'um_position_code_un' => ['type' => 'unique', 'columns' => ['um_position_tenant_id', 'um_position_code']],
        'um_position_on_department_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_position_tenant_id', 'um_position_on_department_id'],
            'foreign_model' => '\Numbers\Users\Organizations\Model\Departments',
            'foreign_columns' => ['on_department_tenant_id', 'on_department_id']
        ],
        'um_position_on_sbu_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_position_tenant_id', 'um_position_on_sbu_id'],
            'foreign_model' => '\Numbers\Users\Organizations\Model\StrategicBusinessUnits',
            'foreign_columns' => ['on_sbu_tenant_id', 'on_sbu_id']
        ]
    ];
    public $indexes = [
        'um_positions_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['um_position_code', 'um_position_name']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'um_position_name' => 'name',
        'um_position_name*' => 'avatar_position_small',
        'um_position_inactive' => 'inactive',
    ];
    public $options_active = [
        'um_position_inactive' => 0
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];

    public $scoped_attributes = [
        'column_key' => 'um_position_id',
        'column_pk_type' => 'int',
        'column_name' => 'U/M Position #',
    ];
}
