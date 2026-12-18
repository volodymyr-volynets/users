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

class ModuleIDs extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M Classification Model Module IDs';
    public $name = 'um_classification_model_module_ids';
    public $pk = ['um_clsmdl_tenant_id', 'um_clsmdl_um_classification_id', 'um_clsmdl_module_code', 'um_clsmdl_module_id', 'um_clsmdl_model_id'];
    public $tenant = true;
    public $orderby = [
        'um_clsmdl_timestamp' => SORT_ASC
    ];
    public $limit;
    public $column_prefix = 'um_clsmdl_';
    public $columns = [
        'um_clsmdl_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_clsmdl_timestamp' => ['name' => 'Timestamp', 'domain' => 'timestamp_now'],
        'um_clsmdl_um_classification_id' => ['name' => 'Classification #', 'domain' => 'classification_id'],
        'um_clsmdl_module_code' => ['name' => 'Module Code', 'domain' => 'module_code'],
        'um_clsmdl_module_id' => ['name' => 'Module #', 'domain' => 'module_id'],
        'um_clsmdl_model_id' => ['name' => 'Model #', 'domain' => 'model_id'],
        'um_clsmdl_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'um_classification_model_module_ids_pk' => ['type' => 'pk', 'columns' => ['um_clsmdl_tenant_id', 'um_clsmdl_um_classification_id', 'um_clsmdl_module_code', 'um_clsmdl_module_id', 'um_clsmdl_model_id']],
        'um_clsmdl_um_classification_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_clsmdl_tenant_id', 'um_clsmdl_um_classification_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Classifications',
            'foreign_columns' => ['um_classification_tenant_id', 'um_classification_id']
        ],
        'um_clsmdl_module_code_fk' => [
            'type' => 'fk',
            'columns' => ['um_clsmdl_module_code'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Modules',
            'foreign_columns' => ['sm_module_code']
        ],
        'um_clsmdl_module_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_clsmdl_tenant_id', 'um_clsmdl_module_id', 'um_clsmdl_module_code'],
            'foreign_model' => '\Numbers\Tenants\Tenants\Model\Modules',
            'foreign_columns' => ['tm_module_tenant_id', 'tm_module_id', 'tm_module_module_code']
        ],
        'um_clsmdl_model_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_clsmdl_model_id'],
            'foreign_model' => '\Numbers\Backend\Db\Common\Model\Models',
            'foreign_columns' => ['sm_model_id']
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

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
