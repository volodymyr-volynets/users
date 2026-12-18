<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Role\Model;

use Object\Table;

class ModuleIDs extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M Role Model Module IDs';
    public $name = 'um_role_model_module_ids';
    public $pk = ['um_rolmdl_tenant_id', 'um_rolmdl_role_id', 'um_rolmdl_module_code', 'um_rolmdl_module_id', 'um_rolmdl_model_id'];
    public $tenant = true;
    public $orderby = [
        'um_rolmdl_timestamp' => SORT_ASC
    ];
    public $limit;
    public $column_prefix = 'um_rolmdl_';
    public $columns = [
        'um_rolmdl_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_rolmdl_timestamp' => ['name' => 'Timestamp', 'domain' => 'timestamp_now'],
        'um_rolmdl_role_id' => ['name' => 'Role #', 'domain' => 'role_id'],
        'um_rolmdl_module_code' => ['name' => 'Module Code', 'domain' => 'module_code'],
        'um_rolmdl_module_id' => ['name' => 'Module #', 'domain' => 'module_id'],
        'um_rolmdl_model_id' => ['name' => 'Model #', 'domain' => 'model_id'],
        'um_rolmdl_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'um_role_model_module_ids_pk' => ['type' => 'pk', 'columns' => ['um_rolmdl_tenant_id', 'um_rolmdl_role_id', 'um_rolmdl_module_code', 'um_rolmdl_module_id', 'um_rolmdl_model_id']],
        'um_rolmdl_role_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_rolmdl_tenant_id', 'um_rolmdl_role_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\Roles',
            'foreign_columns' => ['um_role_tenant_id', 'um_role_id']
        ],
        'um_rolmdl_module_code_fk' => [
            'type' => 'fk',
            'columns' => ['um_rolmdl_module_code'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Modules',
            'foreign_columns' => ['sm_module_code']
        ],
        'um_rolmdl_module_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_rolmdl_tenant_id', 'um_rolmdl_module_id', 'um_rolmdl_module_code'],
            'foreign_model' => '\Numbers\Tenants\Tenants\Model\Modules',
            'foreign_columns' => ['tm_module_tenant_id', 'tm_module_id', 'tm_module_module_code']
        ],
        'um_rolmdl_model_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_rolmdl_model_id'],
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
