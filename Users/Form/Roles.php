<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Form;

use Object\Content\Messages;
use Object\Form\Wrapper\Base;
use Numbers\Tenants\Tenants\Helper\Sequence;
use Numbers\Frontend\HTML\Renderers\Common\Helper\Colors;

class Roles extends Base
{
    public $form_link = 'um_roles';
    public $module_code = 'UM';
    public $title = 'U/M Roles Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'new' => true,
            'back' => true,
            'import' => true
        ]
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        // child containers
        'general_container' => ['default_row_type' => 'grid', 'order' => 32000],
        'organizations_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Organizations',
            'details_pk' => ['um_rolorg_organization_id'],
            'order' => 35000
        ],
        'permissions_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Permissions',
            'details_pk' => ['um_rolperm_module_id', 'um_rolperm_resource_id'],
            'order' => 35000
        ],
        'permission_actions_container' => [
            'type' => 'subdetails',
            'label_name' => 'Actions',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_parent_key' => '\Numbers\Users\Users\Model\Role\Permissions',
            'details_key' => '\Numbers\Users\Users\Model\Role\Permission\Actions',
            'details_pk' => ['um_rolperaction_method_code', 'um_rolperaction_action_id'],
            'order' => 1000,
            'required' => true
        ],
        'permission_subresources_container' => [
            'type' => 'subdetails',
            'label_name' => 'Subresources',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_parent_key' => '\Numbers\Users\Users\Model\Role\Permissions',
            'details_key' => '\Numbers\Users\Users\Model\Role\Permission\Subresources',
            'details_pk' => ['um_rolsubres_rsrsubres_id', 'um_rolsubres_action_id'],
            'order' => 2000,
            'required' => false
        ],
        'permission_modules_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Permission\Modules',
            'details_pk' => ['um_rolprmmod_module_id', 'um_rolprmmod_action_id'],
            'order' => 35000,
        ],
        'permission_access_settings_container' => [
            'type' => 'subdetails',
            'label_name' => 'Access Settings',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_parent_key' => '\Numbers\Users\Users\Model\Role\Permissions',
            'details_key' => '\Numbers\Users\Users\Model\Role\Permission\AccessSettings',
            'details_pk' => ['um_rolacsetting_sm_rsacsertype_code', 'um_rolacsetting_sm_rsacserowner_code'],
            'order' => 35000,
        ],
        'apis_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\APIs',
            'details_pk' => ['um_rolapi_module_id', 'um_rolapi_resource_id'],
            'order' => 35000
        ],
        'api_methods_container' => [
            'type' => 'subdetails',
            'label_name' => 'Methods',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_parent_key' => '\Numbers\Users\Users\Model\Role\APIs',
            'details_key' => '\Numbers\Users\Users\Model\Role\API\Methods',
            'details_pk' => ['um_rolapmethod_method_code'],
            'order' => 1000,
            'required' => true,
        ],
        'parents_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Children',
            'details_pk' => ['um_rolrol_parent_role_id'],
            'order' => 35000
        ],
        'notifications_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Notifications',
            'details_pk' => ['um_rolnoti_module_id', 'um_rolnoti_feature_code'],
            'order' => 35000
        ],
        'features_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Features',
            'details_pk' => ['um_rolfeature_module_id', 'um_rolfeature_feature_code'],
            'order' => 35000
        ],
        'flags_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Flags',
            'details_pk' => ['um_rolsysflag_module_id', 'um_rolsysflag_sysflag_id', 'um_rolsysflag_action_id'],
            'order' => 35000,
        ],
        'policy_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Policy\Policies',
            'details_pk' => ['um_rolpolicy_sm_policy_tenant_id', 'um_rolpolicy_sm_policy_code'],
            'order' => 35000,
        ],
        'policy_group_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Policy\Groups',
            'details_pk' => ['um_rolpolgrp_sm_polgroup_tenant_id', 'um_rolpolgrp_sm_polgroup_id'],
            'order' => 35000,
        ],
        'external_permissions_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\ExternalPermissions',
            'details_pk' => ['um_rolextperm_um_extmdids_id', 'um_rolextperm_um_extresrc_id'],
            'order' => 35000
        ],
        'external_permission_actions_container' => [
            'type' => 'subdetails',
            'label_name' => 'Actions',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_parent_key' => '\Numbers\Users\Users\Model\Role\ExternalPermissions',
            'details_key' => '\Numbers\Users\Users\Model\Role\ExternalPermission\Actions',
            'details_pk' => ['um_rolextpractn_method_code', 'um_rolextpractn_um_extactn_id'],
            'order' => 1000,
            'required' => true
        ],
        'external_permission_subresources_container' => [
            'type' => 'subdetails',
            'label_name' => 'Subresources',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_parent_key' => '\Numbers\Users\Users\Model\Role\ExternalPermissions',
            'details_key' => '\Numbers\Users\Users\Model\Role\ExternalPermission\Subresources',
            'details_pk' => ['um_rolextprsub_um_extsursrc_id', 'um_rolextprsub_um_extactn_id'],
            'order' => 2000,
            'required' => false
        ],
        'external_permission_modules_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\ExternalPermission\Modules',
            'details_pk' => ['um_rolextprmmod_um_extmdids_id', 'um_rolextprmmod_um_extactn_id'],
            'order' => 35000,
        ],
        // models
        'model_prefixes_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Model\Prefixes',
            'details_pk' => ['um_rolmpr_id'],
            'details_autoincrement' => ['um_rolmpr_id'],
            'order' => 35000,
        ],
        'model_module_ids_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Role\Model\ModuleIDs',
            'details_pk' => ['um_rolmdl_module_code', 'um_rolmdl_module_id', 'um_rolmdl_model_id'],
            'order' => 35000,
        ],
    ];

    public $rows = [
        'top' => [
            'um_role_id' => ['order' => 100],
            'um_role_name' => ['order' => 200],
        ],
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'organizations' => ['order' => 150, 'label_name' => 'Organizations'],
            'parents' => ['order' => 200, 'label_name' => 'Inherit'],
            'permissions' => ['order' => 300, 'label_name' => 'Internal Permissions'],
            'external_permissions' => ['order' => 310, 'label_name' => 'External Permissions'],
            'apis' => ['order' => 350, 'label_name' => 'API(s)'],
            'notifications' => ['order' => 400, 'label_name' => 'Notifications'],
            'features' => ['order' => 450, 'label_name' => 'Features'],
            'flags' => ['order' => 500, 'label_name' => 'Flags'],
            'models' => ['order' => 600, 'label_name' => 'Models'],
            'policies' => ['order' => 700, 'label_name' => 'Policies'],
        ]
    ];
    public $elements = [
        'top' => [
            'um_role_id' => [
                'um_role_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Role #', 'domain' => 'role_id_sequence', 'percent' => 50, 'required' => 'c', 'navigation' => true],
                'um_role_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'percent' => 50, 'required' => 'c', 'navigation' => true]
            ],
            'um_role_name' => [
                'um_role_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 95, 'required' => true],
                '__avatar' => ['order' => 2, 'label_name' => 'Avatar', 'type' => 'text', 'percent' => 5, 'custom_renderer' => 'self::renderAvatar'],
            ]
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
            'organizations' => [
                'organizations' => ['container' => 'organizations_container', 'order' => 100],
            ],
            'parents' => [
                'parents' => ['container' => 'parents_container', 'order' => 100],
            ],
            'permissions' => [
                'permissions' => ['container' => 'permissions_container', 'order' => 100],
                '__permission_separator' => ['container' => 'permission_modules_separator_container', 'order' => 200],
                'permission_modules' => ['container' => 'permission_modules_container', 'order' => 300],
            ],
            'external_permissions' => [
                'external_permissions' => ['container' => 'external_permissions_container', 'order' => 100],
                '__external_permission_separator' => ['container' => 'external_permission_modules_separator_container', 'order' => 200],
                'external_permission_modules_container' => ['container' => 'external_permission_modules_container', 'order' => 300],
            ],
            'apis' => [
                'apis' => ['container' => 'apis_container', 'order' => 100],
            ],
            'notifications' => [
                'notifications' => ['container' => 'notifications_container', 'order' => 100],
            ],
            'features' => [
                'features' => ['container' => 'features_container', 'order' => 100],
            ],
            'flags' => [
                'flags' => ['container' => 'flags_container', 'order' => 100],
            ],
            'models' => [
                'models' => ['container' => 'model_prefixes_container', 'order' => 100],
                '__model_separator' => ['container' => 'model_separator', 'order' => 200],
                'module_ids' => ['container' => 'model_module_ids_container', 'order' => 300],
            ],
            'policies' => [
                'policies' => ['container' => 'policy_container', 'order' => 100],
                'separator_2' => ['container' => 'separator_2', 'order' => 150],
                'policy_groups' => ['container' => 'policy_group_container', 'order' => 200],
            ]
        ],
        'general_container' => [
            'um_role_type_id' => [
                'um_role_type_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Type', 'domain' => 'type_id', 'default' => 10, 'percent' => 55, 'required' => true, 'no_choose' => true, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\Model\Role\Types'],
                'um_role_global' => ['order' => 2, 'label_name' => 'Global', 'type' => 'boolean', 'percent' => 15, 'onchange' => 'this.form.submit();'],
                'um_role_super_admin' => ['order' => 3, 'label_name' => 'Super Admin', 'type' => 'boolean', 'percent' => 15],
                'um_role_inactive' => ['order' => 5, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 15]
            ],
            'um_role_icon' => [
                'um_role_icon' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Icon', 'domain' => 'icon', 'null' => true, 'percent' => 50], // , 'method' => 'select', 'options_model' => '\Numbers\Frontend\HTML\FontAwesome\Model\Icons::options', 'searchable' => true
                'um_role_weight' => ['order' => 2, 'label_name' => 'Weight', 'type' => 'integer', 'null' => true, 'required' => true, 'percent' => 25],
                'um_role_sm_secclearlevel_id' => ['order' => 3, 'label_name' => 'Clearance Level', 'domain' => 'clearance_level_id', 'null' => true, 'default' => null, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Security\ClearanceLevels', 'options_options' => ['i18n' => 'skip_sorting']],
            ],
            'um_role_department_id' => [
                'um_role_department_id' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Department', 'domain' => 'department_id', 'null' => true, 'percent' => 100, 'method' => 'select', 'options_model' => '\Numbers\Users\Organizations\Model\Departments::optionsActive', 'searchable' => true],
            ]
        ],
        'organizations_container' => [
            'row1' => [
                'um_rolorg_organization_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Organization', 'domain' => 'organization_id', 'required' => true, 'null' => true, 'details_unique_select' => true, 'percent' => 95, 'method' => 'select', 'searchable' => true, 'tree' => true, 'options_model' => '\Numbers\Users\Organizations\Model\Organizations::optionsGroupedActive', 'onchange' => 'this.form.submit();'],
                'um_rolorg_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ]
        ],
        'parents_container' => [
            'row1' => [
                'um_rolrol_parent_role_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Role', 'domain' => 'role_id', 'required' => true, 'null' => true, 'details_unique_select' => true, 'percent' => 95, 'method' => 'select', 'searchable' => true, 'options_model' => '\Numbers\Users\Users\Model\Roles::optionsActive', 'options_params' => ['um_role_global' => 1], 'onchange' => 'this.form.submit();'],
                'um_rolrol_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ]
        ],
        'permissions_container' => [
            'row1' => [
                'um_rolperm_resource_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Resource', 'domain' => 'resource_id', 'required' => true, 'null' => true, 'details_unique_select' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\DataSource\ACL\Controllers2::optionsJson', 'options_params' => ['sm_resource_acl_permission' => 1, 'sm_resource_type' => 100], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();', 'json_contains' => ['module_id' => 'um_rolperm_module_id', 'resource_id' => 'um_rolperm_resource_id']],
                'um_rolperm_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            self::HIDDEN => [
                'um_rolperm_module_id' => ['order' => 2, 'label_name' => 'Module #', 'domain' => 'module_id', 'required' => true, 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'permission_actions_container' => [
            'row1' => [
                'um_rolperaction_action_id' => ['order' => 2, 'label_name' => 'Action', 'domain' => 'action_id', 'required' => true, 'null' => true, 'details_unique_select' => true, 'percent' => 85, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\DataSource\Resource\Map::optionsJson', 'options_depends' => ['sm_rsrcmp_resource_id' => 'detail::um_rolperm_resource_id'], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();', 'json_contains' => ['action_id' => 'um_rolperaction_action_id', 'method_code' => 'um_rolperaction_method_code']],
                'um_rolperaction_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 15]
            ],
            self::HIDDEN => [
                'um_rolperaction_method_code' => ['order' => 1, 'label_name' => 'Method', 'domain' => 'code', 'required' => true, 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'permission_subresources_container' => [
            'row1' => [
                'um_rolsubres_rsrsubres_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Subresource', 'domain' => 'resource_id', 'required' => true, 'null' => true, 'details_unique_select' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\DataSource\ACL\Subresources::optionsGrouped', 'options_depends' => ['resource_id' => 'detail::um_rolperm_resource_id'], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();'],
                'um_rolsubres_action_id' => ['order' => 2, 'label_name' => 'Action', 'domain' => 'action_id', 'required' => true, 'null' => true, 'percent' => 35, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\DataSource\Subresource\Actions::optionsGrouped', 'options_depends' => ['rsrsubres_id' => 'um_rolsubres_rsrsubres_id'], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();'],
                'um_rolsubres_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 15]
            ],
        ],
        'permission_modules_separator_container' => [
            'permission_modules_separator_container' => [
                self::SEPARATOR_HORIZONTAL => ['order' => 100, 'row_order' => 100, 'label_name' => 'Internal Modules', 'icon' => 'fa-solid fa-dice-d6', 'percent' => 100],
            ],
        ],
        'permission_modules_container' => [
            'row1' => [
                'um_rolprmmod_module_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Module #', 'domain' => 'module_id', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Tenants\Tenants\Model\Modules', 'onchange' => 'this.form.submit();'],
                'um_rolprmmod_action_id' => ['order' => 2, 'label_name' => 'Action', 'domain' => 'action_id', 'required' => true, 'null' => true, 'percent' => 45, 'method' => 'select', 'tree' => true, 'options_model' => '\Numbers\Backend\System\Modules\Model\Resource\Actions::optionsGrouped', 'searchable' => true, 'options_options' => ['i18n' => 'skip_sorting'], 'onchange' => 'this.form.submit();'],
                'um_rolprmmod_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            self::HIDDEN => [
                'um_rolprmmod_module_code' => ['order' => 1, 'label_name' => 'Module Code', 'domain' => 'module_code', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'permission_access_settings_container' => [
            'row1' => [
                'um_rolacsetting_sm_rsacsertype_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Resource\AccessSetting\AccessSettingTypes', 'onchange' => 'this.form.submit();'],
                'um_rolacsetting_sm_rsacserowner_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 45, 'method' => 'select', 'options_model' => null, 'placeholder' => 'Please choose', 'onchange' => 'this.form.submit();'],
                'um_rolacsetting_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ]
        ],
        'external_permissions_container' => [
            'row1' => [
                'um_rolextperm_um_extresrc_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Resource', 'domain' => 'resource_id', 'required' => true, 'null' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\DataSource\Resource\ExternalResources::optionsJson', 'options_params' => ['um_extresrc_acl_permission' => 1, 'um_extresrc_type' => 100], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();', 'json_contains' => ['module_id' => 'um_rolextperm_um_extmdids_id', 'resource_id' => 'um_rolextperm_um_extresrc_id']],
                'um_rolextperm_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            self::HIDDEN => [
                'um_rolextperm_um_extmdids_id' => ['order' => 2, 'label_name' => 'Module #', 'domain' => 'module_id', 'required' => true, 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'external_permission_actions_container' => [
            'row1' => [
                'um_rolextpractn_um_extactn_id' => ['order' => 2, 'label_name' => 'Action', 'domain' => 'action_id', 'required' => true, 'null' => true, 'percent' => 85, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\DataSource\Resource\ExternalResourceMap::optionsJson', 'options_depends' => ['um_extresmap_um_extresrc_id' => 'detail::um_rolextperm_um_extresrc_id'], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();', 'json_contains' => ['action_id' => 'um_rolextpractn_um_extactn_id', 'method_code' => 'um_rolextpractn_method_code']],
                'um_rolextpractn_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 15]
            ],
            self::HIDDEN => [
                'um_rolextpractn_method_code' => ['order' => 1, 'label_name' => 'Method', 'domain' => 'code', 'required' => true, 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'external_permission_subresources_container' => [
            'row1' => [
                'um_rolextprsub_um_extsursrc_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Subresource', 'domain' => 'resource_id', 'required' => true, 'null' => true, 'details_unique_select' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\DataSource\Resource\ExternalSubresources::optionsGrouped', 'options_depends' => ['um_extresrc_id' => 'detail::um_rolextperm_um_extresrc_id'], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();'],
                'um_rolextprsub_um_extactn_id' => ['order' => 2, 'label_name' => 'Action', 'domain' => 'action_id', 'required' => true, 'null' => true, 'percent' => 35, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\DataSource\Resource\ExternalSubresourceActions::optionsGrouped', 'options_depends' => ['um_extsursrc_id' => 'um_rolextprsub_um_extsursrc_id'], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();'],
                'um_rolextprsub_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 15]
            ],
        ],
        'external_permission_modules_separator_container' => [
            'external_permission_modules_separator_container' => [
                self::SEPARATOR_HORIZONTAL => ['order' => 100, 'row_order' => 100, 'label_name' => 'External Modules', 'icon' => 'fa-solid fa-dice-d6', 'percent' => 100],
            ],
        ],
        'external_permission_modules_container' => [
            'row1' => [
                'um_rolextprmmod_um_extmdids_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Module #', 'domain' => 'module_id', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\Model\Resource\ExternalModuleIDs', 'onchange' => 'this.form.submit();'],
                'um_rolextprmmod_um_extactn_id' => ['order' => 2, 'label_name' => 'Action', 'domain' => 'action_id', 'required' => true, 'null' => true, 'percent' => 45, 'method' => 'select', 'tree' => true, 'options_model' => '\Numbers\Users\Users\Model\Resource\ExternalActions::optionsGrouped', 'searchable' => true, 'options_options' => ['i18n' => 'skip_sorting'], 'onchange' => 'this.form.submit();'],
                'um_rolextprmmod_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            self::HIDDEN => [
                'um_rolextprmmod_um_extmdl_code' => ['order' => 1, 'label_name' => 'Module Code', 'domain' => 'module_code', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'apis_container' => [
            'row1' => [
                'um_rolapi_resource_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Resource', 'domain' => 'resource_id', 'required' => true, 'null' => true, 'details_unique_select' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\DataSource\ACL\Controllers2::optionsJson', 'options_params' => ['sm_resource_acl_permission' => 1, 'sm_resource_type' => 150], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();', 'json_contains' => ['module_id' => 'um_rolapi_module_id', 'resource_id' => 'um_rolapi_resource_id']],
                'um_rolapi_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            self::HIDDEN => [
                'um_rolapi_module_id' => ['order' => 2, 'label_name' => 'Module #', 'domain' => 'module_id', 'required' => true, 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'api_methods_container' => [
            'row1' => [
                'um_rolapmethod_method_code' => ['order' => 1, 'label_name' => 'Method', 'domain' => 'code', 'required' => true, 'null' => true, 'details_unique_select' => true, 'percent' => 90, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Resource\APIMethods::optionsActive', 'options_depends' => ['sm_rsrcapimeth_resource_id' => 'detail::um_rolapi_resource_id'], 'searchable' => true, 'onchange' => 'this.form.submit();'],
                'um_rolapmethod_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 10]
            ]
        ],
        'notifications_container' => [
            'row1' => [
                'um_rolnoti_module_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Notification', 'domain' => 'module_id', 'required' => true, 'details_unique_select' => true, 'null' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Tenants\Tenants\DataSource\Module\Features::optionsJson', 'options_params' => ['sm_feature_type' => 20], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();', 'json_contains' => ['module_id' => 'um_rolnoti_module_id', 'feature_code' => 'um_rolnoti_feature_code']],
                'um_rolnoti_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            self::HIDDEN => [
                'um_rolnoti_feature_code' => ['order' => 4, 'label_name' => 'Feature', 'domain' => 'feature_code', 'required' => true, 'null' => true, 'method' => 'hidden']
            ]
        ],
        'features_container' => [
            'row1' => [
                'um_rolfeature_module_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Feature', 'domain' => 'module_id', 'required' => true, 'details_unique_select' => true, 'null' => true, 'percent' => 95, 'method' => 'select', 'options_model' => '\Numbers\Tenants\Tenants\DataSource\Module\Features::optionsJson', 'options_params' => ['sm_feature_type' => 40], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();', 'json_contains' => ['module_id' => 'um_rolfeature_module_id', 'feature_code' => 'um_rolfeature_feature_code']],
                'um_rolfeature_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            self::HIDDEN => [
                'um_rolfeature_feature_code' => ['order' => 4, 'label_name' => 'Feature', 'domain' => 'feature_code', 'required' => true, 'null' => true, 'method' => 'hidden']
            ]
        ],
        'flags_container' => [
            'row1' => [
                'um_rolsysflag_module_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Flag', 'domain' => 'module_id', 'required' => true, 'details_unique_select' => true, 'null' => true, 'percent' => 60, 'placeholder' => 'Flag', 'method' => 'select', 'options_model' => '\Numbers\Users\Users\DataSource\ACL\Flags::optionsJson', 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();', 'json_contains' => ['module_id' => 'um_rolsysflag_module_id', 'sysflag_id' => 'um_rolsysflag_sysflag_id']],
                'um_rolsysflag_action_id' => ['order' => 2, 'label_name' => 'Action', 'domain' => 'action_id', 'required' => true, 'null' => true, 'percent' => 35, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\DataSource\Flag\Actions::optionsGrouped', 'options_depends' => ['sysflag_id' => 'um_rolsysflag_sysflag_id'], 'tree' => true, 'searchable' => true, 'onchange' => 'this.form.submit();'],
                'um_rolsysflag_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            self::HIDDEN => [
                'um_rolsysflag_sysflag_id' => ['order' => 4, 'label_name' => 'System Flag #', 'domain' => 'resource_id', 'required' => true, 'null' => true, 'method' => 'hidden']
            ]
        ],
        'policy_container' => [
            'row1' => [
                'um_rolpolicy_sm_policy_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Policy', 'domain' => 'group_code', 'required' => true, 'null' => true, 'details_unique_select' => true, 'percent' => 95, 'method' => 'select', 'searchable' => true, 'options_model' => '\Numbers\Backend\System\Policies\DataSource\Policies::optionsJson', 'onchange' => 'this.form.submit();', 'json_contains' => ['sm_policy_tenant_id' => 'um_rolpolicy_sm_policy_tenant_id', 'sm_policy_code' => 'um_rolpolicy_sm_policy_code']],
                'um_rolpolicy_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ],
            self::HIDDEN => [
                'um_rolpolicy_sm_policy_tenant_id' => ['label_name' => 'Policy Tenant #', 'domain' => 'tenant_id', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'separator_2' => [
            'separator_2' => [
                self::SEPARATOR_HORIZONTAL => ['order' => 100, 'row_order' => 100, 'label_name' => 'Policy Groups', 'icon' => 'fa-regular fa-object-group', 'percent' => 100],
            ],
        ],
        'policy_group_container' => [
            'row1' => [
                'um_rolpolgrp_sm_polgroup_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'group_id', 'required' => true, 'null' => true, 'details_unique_select' => true, 'percent' => 95, 'method' => 'select', 'searchable' => true, 'options_model' => '\Numbers\Backend\System\Policies\DataSource\Groups::optionsJson', 'onchange' => 'this.form.submit();', 'json_contains' => ['sm_polgroup_tenant_id' => 'um_rolpolgrp_sm_polgroup_tenant_id', 'sm_polgroup_id' => 'um_rolpolgrp_sm_polgroup_id']],
                'um_rolpolgrp_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5],
            ],
            self::HIDDEN => [
                'um_rolpolgrp_sm_polgroup_tenant_id' => ['label_name' => 'Policy Group Tenant #', 'domain' => 'tenant_id', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'model_prefixes_container' => [
            'row1' => [
                'um_rolmpr_prefixes' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Prefixes', 'domain' => 'prefixes', 'null' => true, 'required' => true, 'percent' => 95, 'method' => 'textarea', 'rows' => 5],
                'um_rolmpr_inactive' => ['order' => 2, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            self::HIDDEN => [
                'um_rolmpr_id' => ['label_name' => 'Detail #', 'domain' => 'detail_id', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'model_separator' => [
            'model_separator' => [
                self::SEPARATOR_HORIZONTAL => ['order' => 100, 'row_order' => 100, 'label_name' => 'Module IDs', 'icon' => 'fa-solid fa-dice-d6', 'percent' => 100],
            ]
        ],
        'model_module_ids_container' => [
            'row1' => [
                'um_rolmdl_module_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Module Code', 'domain' => 'module_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Modules', 'onchange' => 'this.form.submit();'],
                'um_rolmdl_module_id' => ['order' => 2, 'label_name' => 'Module #', 'domain' => 'module_id', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Tenants\Tenants\Model\Modules', 'options_depends' => ['tm_module_module_code' => 'um_rolmdl_module_code'], 'onchange' => 'this.form.submit();'],
                'um_rolmdl_model_id' => ['order' => 3, 'label_name' => 'Model #', 'domain' => 'model_id', 'null' => true, 'required' => true, 'percent' => 45, 'method' => 'select', 'options_model' => '\Numbers\Backend\Db\Common\Model\Models', 'options_depends' => ['sm_model_module_code' => 'um_rolmdl_module_code'], 'onchange' => 'this.form.submit();'],
                'um_rolmdl_inactive' => ['order' => 4, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'UM Roles',
        'model' => '\Numbers\Users\Users\Model\Roles',
        'details' => [
            '\Numbers\Users\Users\Model\Role\Children' => [
                'name' => 'UM Role Children',
                'pk' => ['um_rolrol_tenant_id', 'um_rolrol_parent_role_id', 'um_rolrol_child_role_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolrol_tenant_id', 'um_role_id' => 'um_rolrol_child_role_id']
            ],
            '\Numbers\Users\Users\Model\Role\Permissions' => [
                'name' => 'UM Role Permissions',
                'pk' => ['um_rolperm_tenant_id', 'um_rolperm_role_id', 'um_rolperm_module_id', 'um_rolperm_resource_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolperm_tenant_id', 'um_role_id' => 'um_rolperm_role_id'],
                'details' => [
                    '\Numbers\Users\Users\Model\Role\Permission\Actions' => [
                        'name' => 'UM Role Permission Actions',
                        'pk' => ['um_rolperaction_tenant_id', 'um_rolperaction_role_id', 'um_rolperaction_module_id', 'um_rolperaction_resource_id', 'um_rolperaction_method_code', 'um_rolperaction_action_id'],
                        'type' => '1M',
                        'map' => ['um_rolperm_tenant_id' => 'um_rolperaction_tenant_id', 'um_rolperm_role_id' => 'um_rolperaction_role_id', 'um_rolperm_module_id' => 'um_rolperaction_module_id', 'um_rolperm_resource_id' => 'um_rolperaction_resource_id'],
                    ],
                    '\Numbers\Users\Users\Model\Role\Permission\Subresources' => [
                        'name' => 'UM Role Permission Subresources',
                        'pk' => ['um_rolsubres_tenant_id', 'um_rolsubres_role_id', 'um_rolsubres_module_id', 'um_rolsubres_resource_id', 'um_rolsubres_rsrsubres_id', 'um_rolsubres_action_id'],
                        'type' => '1M',
                        'map' => ['um_rolperm_tenant_id' => 'um_rolsubres_tenant_id', 'um_rolperm_role_id' => 'um_rolsubres_role_id', 'um_rolperm_module_id' => 'um_rolsubres_module_id', 'um_rolperm_resource_id' => 'um_rolsubres_resource_id'],
                    ],
                    '\Numbers\Users\Users\Model\Role\Permission\AccessSettings' => [
                        'name' => 'UM Role Permission Access Settings',
                        'pk' => ['um_rolacsetting_tenant_id', 'um_rolacsetting_role_id', 'um_rolacsetting_module_id', 'um_rolacsetting_resource_id', 'um_rolacsetting_sm_rsacsertype_code', 'um_rolacsetting_sm_rsacserowner_code'],
                        'type' => '1M',
                        'map' => ['um_rolperm_tenant_id' => 'um_rolacsetting_tenant_id', 'um_rolperm_role_id' => 'um_rolacsetting_role_id', 'um_rolperm_module_id' => 'um_rolacsetting_module_id', 'um_rolperm_resource_id' => 'um_rolacsetting_resource_id'],
                    ]
                ]
            ],
            '\Numbers\Users\Users\Model\Role\Permission\Modules' => [
                'name' => 'UM Role Permission Modules',
                'pk' => ['um_rolprmmod_tenant_id', 'um_rolprmmod_role_id', 'um_rolprmmod_module_id', 'um_rolprmmod_action_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolprmmod_tenant_id', 'um_role_id' => 'um_rolprmmod_role_id'],
            ],
            '\Numbers\Users\Users\Model\Role\APIs' => [
                'name' => 'UM Role APIs',
                'pk' => ['um_rolapi_tenant_id', 'um_rolapi_role_id', 'um_rolapi_module_id', 'um_rolapi_resource_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolapi_tenant_id', 'um_role_id' => 'um_rolapi_role_id'],
                'details' => [
                    '\Numbers\Users\Users\Model\Role\API\Methods' => [
                        'name' => 'UM Role API Methods',
                        'pk' => ['um_rolapmethod_tenant_id', 'um_rolapmethod_role_id', 'um_rolapmethod_module_id', 'um_rolapmethod_resource_id', 'um_rolapmethod_method_code'],
                        'type' => '1M',
                        'map' => ['um_rolapi_tenant_id' => 'um_rolapmethod_tenant_id', 'um_rolapi_role_id' => 'um_rolapmethod_role_id', 'um_rolapi_module_id' => 'um_rolapmethod_module_id', 'um_rolapi_resource_id' => 'um_rolapmethod_resource_id'],
                    ]
                ]
            ],
            '\Numbers\Users\Users\Model\Role\Notifications' => [
                'name' => 'UM Role Notifications',
                'pk' => ['um_rolnoti_tenant_id', 'um_rolnoti_role_id', 'um_rolnoti_module_id', 'um_rolnoti_feature_code'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolnoti_tenant_id', 'um_role_id' => 'um_rolnoti_role_id']
            ],
            '\Numbers\Users\Users\Model\Role\Features' => [
                'name' => 'UM Role Features',
                'pk' => ['um_rolfeature_tenant_id', 'um_rolfeature_role_id', 'um_rolfeature_module_id', 'um_rolfeature_feature_code'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolfeature_tenant_id', 'um_role_id' => 'um_rolfeature_role_id']
            ],
            '\Numbers\Users\Users\Model\Role\Organizations' => [
                'name' => 'UM Role Organizations',
                'pk' => ['um_rolorg_tenant_id', 'um_rolorg_role_id', 'um_rolorg_organization_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolorg_tenant_id', 'um_role_id' => 'um_rolorg_role_id']
            ],
            '\Numbers\Users\Users\Model\Role\Flags' => [
                'name' => 'UM Role Flags',
                'pk' => ['um_rolsysflag_tenant_id', 'um_rolsysflag_role_id', 'um_rolsysflag_module_id', 'um_rolsysflag_sysflag_id', 'um_rolsysflag_action_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolsysflag_tenant_id', 'um_role_id' => 'um_rolsysflag_role_id']
            ],
            '\Numbers\Users\Users\Model\Role\Policy\Policies' => [
                'name' => 'UM Role Policies',
                'pk' => ['um_rolpolicy_tenant_id', 'um_rolpolicy_role_id', 'um_rolpolicy_sm_policy_tenant_id', 'um_rolpolicy_sm_policy_code'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolpolicy_tenant_id', 'um_role_id' => 'um_rolpolicy_role_id']
            ],
            '\Numbers\Users\Users\Model\Role\Policy\Groups' => [
                'name' => 'UM Role Policy Groups',
                'pk' => ['um_rolpolgrp_tenant_id', 'um_rolpolgrp_role_id', 'um_rolpolgrp_sm_polgroup_tenant_id', 'um_rolpolgrp_sm_polgroup_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolpolgrp_tenant_id', 'um_role_id' => 'um_rolpolgrp_role_id']
            ],
            '\Numbers\Users\Users\Model\Role\ExternalPermissions' => [
                'name' => 'UM Role External Permissions',
                'pk' => ['um_rolextperm_tenant_id', 'um_rolextperm_role_id', 'um_rolextperm_um_extmdids_id', 'um_rolextperm_um_extresrc_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolextperm_tenant_id', 'um_role_id' => 'um_rolextperm_role_id'],
                'details' => [
                    '\Numbers\Users\Users\Model\Role\ExternalPermission\Actions' => [
                        'name' => 'UM Role External Permission Actions',
                        'pk' => ['um_rolextpractn_tenant_id', 'um_rolextpractn_role_id', 'um_rolextpractn_um_extmdids_id', 'um_rolextpractn_um_extresrc_id', 'um_rolextpractn_method_code', 'um_rolextpractn_um_extactn_id'],
                        'type' => '1M',
                        'map' => ['um_rolextperm_tenant_id' => 'um_rolextpractn_tenant_id', 'um_rolextperm_role_id' => 'um_rolextpractn_role_id', 'um_rolextperm_um_extmdids_id' => 'um_rolextpractn_um_extmdids_id', 'um_rolextperm_um_extresrc_id' => 'um_rolextpractn_um_extresrc_id'],
                    ],
                    '\Numbers\Users\Users\Model\Role\ExternalPermission\Subresources' => [
                        'name' => 'UM Role External Permission Subresources',
                        'pk' => ['um_rolextprsub_tenant_id', 'um_rolextprsub_role_id', 'um_rolextprsub_um_extmdids_id', 'um_rolextprsub_um_extresrc_id', 'um_rolextprsub_um_extsursrc_id', 'um_rolextprsub_um_extactn_id'],
                        'type' => '1M',
                        'map' => ['um_rolextperm_tenant_id' => 'um_rolextprsub_tenant_id', 'um_rolextperm_role_id' => 'um_rolextprsub_role_id', 'um_rolextperm_um_extmdids_id' => 'um_rolextprsub_um_extmdids_id', 'um_rolextperm_um_extresrc_id' => 'um_rolextprsub_um_extresrc_id'],
                    ]
                ]
            ],
            '\Numbers\Users\Users\Model\Role\ExternalPermission\Modules' => [
                'name' => 'UM Role External Permission Modules',
                'pk' => ['um_rolextprmmod_tenant_id', 'um_rolextprmmod_role_id', 'um_rolextprmmod_um_extmdids_id', 'um_rolextprmmod_um_extactn_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolextprmmod_tenant_id', 'um_role_id' => 'um_rolextprmmod_role_id'],
            ],
            '\Numbers\Users\Users\Model\Role\Model\Prefixes' => [
                'name' => 'UM Role Model Prefixes',
                'pk' => ['um_rolmpr_tenant_id', 'um_rolmpr_role_id', 'um_rolmpr_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolmpr_tenant_id', 'um_role_id' => 'um_rolmpr_role_id'],
            ],
            '\Numbers\Users\Users\Model\Role\Model\ModuleIDs' => [
                'name' => 'UM Role Model Module IDs',
                'pk' => ['um_rolmdl_tenant_id', 'um_rolmdl_role_id', 'um_rolmdl_module_code', 'um_rolmdl_module_id', 'um_rolmdl_model_id'],
                'type' => '1M',
                'map' => ['um_role_tenant_id' => 'um_rolmdl_tenant_id', 'um_role_id' => 'um_rolmdl_role_id'],
            ],
        ]
    ];

    public $preload_models = [
        'access_setting_types' => [
            'model' => '\Numbers\Backend\System\Modules\Model\Resource\AccessSetting\AccessSettingTypes',
            'partial' => false,
        ],
        'resources' => [
            'model' => '\Numbers\Backend\System\Modules\Model\Resources',
            'partial' => true,
            'ids_from_collection' => ['\Numbers\Users\Users\Model\Role\Permissions', '$key', 'um_rolperm_resource_id'],
            'pk' => ['sm_resource_id']
        ]
    ];

    public function validate(& $form)
    {
        if (!empty($form->values['um_role_global'])) {
            if (!empty($form->values['um_role_super_admin'])) {
                $form->error(DANGER, 'Global roles cannot be super admins!', 'um_role_super_admin');
            }
            // empty other values
            $form->values['\Numbers\Users\Users\Model\Role\Children'] = [];
            $form->values['\Numbers\Users\Users\Model\Role\Organizations'] = [];
        }
        // roles must have mandatory organizations
        if (empty($form->values['um_role_global']) && empty($form->values['um_role_super_admin'])) {
            if (empty($form->values['\Numbers\Users\Users\Model\Role\Organizations'])) {
                $form->error(DANGER, Messages::REQUIRED_FIELD, '\Numbers\Users\Users\Model\Role\Organizations[1][um_rolorg_organization_id]');
            }
        }
        // permissions
        foreach ($form->values['\Numbers\Users\Users\Model\Role\Permissions'] ?? [] as $k => $v) {
            $acl_access_settings = $form->getPreloadModel('resources', [$v['um_rolperm_resource_id']], 'sm_resource_acl_access_settings');
            if (!empty($acl_access_settings) && empty($v['\Numbers\Users\Users\Model\Role\Permission\AccessSettings'])) {
                $form->validateQuickRequired(['\Numbers\Users\Users\Model\Role\Permissions', $k, '\Numbers\Users\Users\Model\Role\Permission\AccessSettings', 1, 'um_rolacsetting_sm_rsacsertype_code']);
            }
        }
        // generate new sequence
        if (empty($form->values['um_role_code'])) {
            $form->values['um_role_code'] = Sequence::nextval('DEFAULT', 'ROL', 'UM', \Tenant::id(), true);
        }
    }

    public function processOptionsModels(& $form, $field_name, $details_key, $details_parent_key, & $where)
    {
        if ($field_name == 'um_rolrel_relationship_code') {
            $where['selected_organizations'] = array_extract_values_by_key($form->values['\Numbers\Users\Users\Model\Role\Organizations'], 'um_rolorg_organization_id', ['unique' => true]);
        }
    }

    public function overrideDetailValue(& $form, & $options, & $value, & $neighbouring_values)
    {
        if ($options['options']['field_name'] == 'um_rolacsetting_sm_rsacserowner_code') {
            if (!empty($neighbouring_values['um_rolacsetting_sm_rsacsertype_code'])) {
                $options['options']['options_model'] = $form->getPreloadModel('access_setting_types', [$neighbouring_values['um_rolacsetting_sm_rsacsertype_code']], 'sm_rsacsertype_model');
            }
        }
    }

    public function overrideTabs(& $form, & $tab_options, & $tab_name, & $neighbouring_values = [])
    {
        // we hide all tabs if global
        if (!empty($form->values['um_role_global'])) {
            if (in_array($tab_name, ['organizations', 'parents', 'assigments'])) {
                return ['hidden' => true];
            }
        }
    }

    public function renderAvatar(& $form, & $options, & $value, & $neighbouring_values)
    {
        // check if we have permissions
        if (!empty($form->values['um_role_name'])) {
            return Colors::renderAvatar($form->values['um_role_name'], 'role', false) . ' ' . Colors::renderAvatar($form->values['um_role_name'], 'role', true);
        } else {
            return '';
        }
    }
}
