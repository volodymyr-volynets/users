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

class ExternalResources extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M ABAC Rule External Resources';
    public $name = 'um_abac_rule_external_resources';
    public $pk = ['um_abacrulextres_tenant_id', 'um_abacrulextres_um_abacrule_id', 'um_abacrulextres_um_extmdids_id', 'um_abacrulextres_um_extresrc_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'um_abacrulextres_';
    public $columns = [
        'um_abacrulextres_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_abacrulextres_timestamp' => ['name' => 'Timestamp', 'domain' => 'timestamp_now'],
        'um_abacrulextres_um_abacrule_id' => ['name' => 'Rule #', 'domain' => 'rule_id'],
        'um_abacrulextres_um_extmdids_id' => ['name' => 'Module #', 'domain' => 'module_id'],
        'um_abacrulextres_um_extresrc_id' => ['name' => 'Resource #', 'domain' => 'resource_id'],
        'um_abacrulextres_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'um_abac_rule_external_resources_pk' => ['type' => 'pk', 'columns' => ['um_abacrulextres_tenant_id', 'um_abacrulextres_um_abacrule_id', 'um_abacrulextres_um_extmdids_id', 'um_abacrulextres_um_extresrc_id']],
        'um_abacrulextres_um_abacrule_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_abacrulextres_tenant_id', 'um_abacrulextres_um_abacrule_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\ABAC\Rules',
            'foreign_columns' => ['um_abacrule_tenant_id', 'um_abacrule_id']
        ],
        'um_abacrulextres_um_extresrc_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_abacrulextres_tenant_id', 'um_abacrulextres_um_extresrc_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Resource\ExternalResources',
            'foreign_columns' => ['um_extresrc_tenant_id', 'um_extresrc_id']
        ],
        'um_abacrulextres_um_extmdids_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_abacrulextres_tenant_id', 'um_abacrulextres_um_extmdids_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Resource\ExternalModuleIDs',
            'foreign_columns' => ['um_extmdids_tenant_id', 'um_extmdids_id']
        ],
    ];
    public $history = false;
    public $audit = false;
    public $optimistic_lock = false;
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'public',
        'protection' => 0,
        'scope' => 'global'
    ];
}
