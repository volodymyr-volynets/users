<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Classification\Model;

use Object\Table;

class Prefixes extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M Classification Model Prefixes';
    public $name = 'um_classification_model_prefixes';
    public $pk = ['um_clsmpr_tenant_id', 'um_clsmpr_um_classification_id', 'um_clsmpr_id'];
    public $tenant = true;
    public $orderby = [
        'um_clsmpr_timestamp' => SORT_ASC
    ];
    public $limit;
    public $column_prefix = 'um_clsmpr_';
    public $columns = [
        'um_clsmpr_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_clsmpr_timestamp' => ['name' => 'Timestamp', 'domain' => 'timestamp_now'],
        'um_clsmpr_um_classification_id' => ['name' => 'Classification #', 'domain' => 'classification_id'],
        'um_clsmpr_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        'um_clsmpr_prefixes' => ['name' => 'Prefixes', 'domain' => 'prefixes'],
        'um_clsmpr_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'um_classification_model_prefixes_pk' => ['type' => 'pk', 'columns' => ['um_clsmpr_tenant_id', 'um_clsmpr_um_classification_id', 'um_clsmpr_id']],
        'um_clsmpr_um_classification_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_clsmpr_tenant_id', 'um_clsmpr_um_classification_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Classifications',
            'foreign_columns' => ['um_classification_tenant_id', 'um_classification_id']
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
