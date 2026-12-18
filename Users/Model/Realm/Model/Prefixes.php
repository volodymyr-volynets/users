<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Realm\Model;

use Object\Table;

class Prefixes extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M Realm Model Prefixes';
    public $name = 'um_realm_model_prefixes';
    public $pk = ['um_reampr_tenant_id', 'um_reampr_um_realm_id', 'um_reampr_id'];
    public $tenant = true;
    public $orderby = [
        'um_reampr_timestamp' => SORT_ASC
    ];
    public $limit;
    public $column_prefix = 'um_reampr_';
    public $columns = [
        'um_reampr_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_reampr_timestamp' => ['name' => 'Timestamp', 'domain' => 'timestamp_now'],
        'um_reampr_um_realm_id' => ['name' => 'Realm #', 'domain' => 'realm_id'],
        'um_reampr_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        'um_reampr_prefixes' => ['name' => 'Prefixes', 'domain' => 'prefixes'],
        'um_reampr_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'um_realm_model_prefixes_pk' => ['type' => 'pk', 'columns' => ['um_reampr_tenant_id', 'um_reampr_um_realm_id', 'um_reampr_id']],
        'um_reampr_um_realm_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_reampr_tenant_id', 'um_reampr_um_realm_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Realms',
            'foreign_columns' => ['um_realm_tenant_id', 'um_realm_id']
        ],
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

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
