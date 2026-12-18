<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\ABAC\Rule;

use Object\Table;

class Details extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M ABAC Rule Details';
    public $name = 'um_abac_rule_details';
    public $pk = ['um_abacruldetail_tenant_id', 'um_abacruldetail_um_abacrule_id', 'um_abacruldetail_id'];
    public $tenant = true;
    public $orderby = [
        'um_abacruldetail_order' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'um_abacruldetail_';
    public $columns = [
        'um_abacruldetail_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_abacruldetail_um_abacrule_id' => ['name' => 'Rule #', 'domain' => 'rule_id'],
        'um_abacruldetail_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        'um_abacruldetail_um_abacruloper_code' => ['name' => 'Operator', 'domain' => 'type_code', 'options_model' => '\Numbers\Users\Users\Model\ABAC\Rule\Operators'],
        'um_abacruldetail_field' => ['name' => 'Field', 'domain' => 'code'],
        'um_abacruldetail_sm_sharetype_code' => ['name' => 'Field Type', 'domain' => 'type_code', 'null' => true],
        'um_abacruldetail_group' => ['name' => 'Group', 'domain' => 'code', 'null' => true],
        'um_abacruldetail_options_value_id' => ['name' => 'Options Value #', 'domain' => 'big_id', 'null' => true],
        'um_abacruldetail_options_value_code' => ['name' => 'Options Value Code', 'type' => 'text', 'null' => true],
        'um_abacruldetail_range_value_id1' => ['name' => 'Range Value 1', 'domain' => 'big_id', 'null' => true],
        'um_abacruldetail_range_value_id2' => ['name' => 'Range Value 2', 'domain' => 'big_id', 'null' => true],
        'um_abacruldetail_order' => ['name' => 'Order', 'domain' => 'order'],
        'um_abacruldetail_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'um_abac_rule_details_pk' => ['type' => 'pk', 'columns' => ['um_abacruldetail_tenant_id', 'um_abacruldetail_um_abacrule_id', 'um_abacruldetail_id']],
        'um_abacruldetail_group_um' => ['type' => 'unique', 'columns' => ['um_abacruldetail_tenant_id', 'um_abacruldetail_um_abacrule_id', 'um_abacruldetail_group']],
        'um_abacruldetail_um_abacrule_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_abacruldetail_tenant_id', 'um_abacruldetail_um_abacrule_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\ABAC\Rules',
            'foreign_columns' => ['um_abacrule_tenant_id', 'um_abacrule_id']
        ]
    ];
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

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
