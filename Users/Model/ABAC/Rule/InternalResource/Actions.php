<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\ABAC\Rule\InternalResource;

use Object\Table;

class Actions extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M ABAC Internal Resource Actions';
    public $name = 'um_abac_rule_internal_resource_actions';
    public $pk = ['um_abacrulresaction_tenant_id', 'um_abacrulresaction_um_abacrule_id', 'um_abacrulresaction_module_id', 'um_abacrulresaction_resource_id', 'um_abacrulresaction_method_code', 'um_abacrulresaction_action_id'];
    public $tenant = true;
    public $orderby = [
        'um_abacrulresaction_action_id' => SORT_ASC
    ];
    public $limit;
    public $column_prefix = 'um_abacrulresaction_';
    public $columns = [
        'um_abacrulresaction_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_abacrulresaction_um_abacrule_id' => ['name' => 'Rule #', 'domain' => 'rule_id'],
        'um_abacrulresaction_module_id' => ['name' => 'Module #', 'domain' => 'module_id'],
        'um_abacrulresaction_resource_id' => ['name' => 'Resource #', 'domain' => 'resource_id'],
        'um_abacrulresaction_method_code' => ['name' => 'Method Code', 'domain' => 'code'],
        'um_abacrulresaction_action_id' => ['name' => 'Action #', 'domain' => 'action_id'],
        'um_abacrulresaction_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'um_abac_rule_internal_resource_actions_pk' => ['type' => 'pk', 'columns' => ['um_abacrulresaction_tenant_id', 'um_abacrulresaction_um_abacrule_id', 'um_abacrulresaction_module_id', 'um_abacrulresaction_resource_id', 'um_abacrulresaction_method_code', 'um_abacrulresaction_action_id']],
        'um_abacrulresaction_resource_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_abacrulresaction_tenant_id', 'um_abacrulresaction_um_abacrule_id', 'um_abacrulresaction_module_id', 'um_abacrulresaction_resource_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\ABAC\Rule\InternalResources',
            'foreign_columns' => ['um_abacrulresource_tenant_id', 'um_abacrulresource_um_abacrule_id', 'um_abacrulresource_module_id', 'um_abacrulresource_sm_resource_id']
        ],
        'um_abacrulresaction_action_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_abacrulresaction_resource_id', 'um_abacrulresaction_method_code', 'um_abacrulresaction_action_id'],
            'foreign_model' => '\Numbers\Backend\System\Modules\Model\Resource\Map',
            'foreign_columns' => ['sm_rsrcmp_resource_id', 'sm_rsrcmp_method_code', 'sm_rsrcmp_action_id']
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
