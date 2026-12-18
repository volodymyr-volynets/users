<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\ABAC\Scope;

use Object\Table;

class Types extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M ABAC Scope Types';
    public $name = 'um_abac_scope_types';
    public $pk = ['um_abacscoptype_tenant_id', 'um_abacscoptype_code'];
    public $tenant = true;
    public $orderby = ['um_abacscoptype_order' => SORT_ASC];
    public $limit;
    public $column_prefix = 'um_abacscoptype_';
    public $columns = [
        'um_abacscoptype_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_abacscoptype_code' => ['name' => 'Code', 'domain' => 'code'],
        'um_abacscoptype_name' => ['name' => 'Name', 'domain' => 'name'],
        'um_abacscoptype_description' => ['name' => 'Description', 'domain' => 'description', 'null' => true],
        'um_abacscoptype_order' => ['name' => 'Order', 'domain' => 'order'],
        'um_abacscoptype_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];

    public $constraints = [
        'um_abac_scope_types_pk' => ['type' => 'pk', 'columns' => ['um_abacscoptype_tenant_id', 'um_abacscoptype_code']],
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
