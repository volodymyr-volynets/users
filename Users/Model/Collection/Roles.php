<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Collection;

use Object\Collection;

class Roles extends Collection
{
    public $data = [
        'name' => 'Roles',
        'model' => '\Numbers\Users\Users\Model\Roles',
        'pk' => ['um_role_tenant_id', 'um_role_id'],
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
}
