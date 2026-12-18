<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Team\Model;

use Object\Table;

class Prefixes extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M Team Model Prefixes';
    public $name = 'um_team_model_prefixes';
    public $pk = ['um_temmpr_tenant_id', 'um_temmpr_team_id', 'um_temmpr_id'];
    public $tenant = true;
    public $orderby = [
        'um_temmpr_timestamp' => SORT_ASC
    ];
    public $limit;
    public $column_prefix = 'um_temmpr_';
    public $columns = [
        'um_temmpr_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_temmpr_timestamp' => ['name' => 'Timestamp', 'domain' => 'timestamp_now'],
        'um_temmpr_team_id' => ['name' => 'Team #', 'domain' => 'team_id'],
        'um_temmpr_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        'um_temmpr_prefixes' => ['name' => 'Prefixes', 'domain' => 'prefixes'],
        'um_temmpr_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'um_team_model_prefixes_pk' => ['type' => 'pk', 'columns' => ['um_temmpr_tenant_id', 'um_temmpr_team_id', 'um_temmpr_id']],
        'um_temmpr_team_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_temmpr_tenant_id', 'um_temmpr_team_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Teams',
            'foreign_columns' => ['um_team_tenant_id', 'um_team_id']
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
