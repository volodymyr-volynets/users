<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Data;

class Import extends \Object\Import
{
    public $data = [
        'modules' => [
            'options' => [
                'pk' => ['sm_module_code'],
                'model' => '\Numbers\Backend\System\Modules\Model\Collection\Modules',
                'method' => 'save',
                'tenants_mode' => 'everyone',
            ],
            'data' => [
                [
                    'sm_module_code' => 'UM',
                    'sm_module_type' => 20,
                    'sm_module_name' => 'U/M User Management',
                    'sm_module_abbreviation' => 'U/M',
                    'sm_module_icon' => 'fa-regular fa-user',
                    'sm_module_transactions' => 0,
                    'sm_module_multiple' => 0,
                    'sm_module_activation_model' => null,
                    'sm_module_custom_activation' => false,
                    'sm_module_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => []
                ]
            ]
        ],
        'user_types' => [
            'options' => [
                'pk' => ['um_usrtype_id'],
                'model' => '\Numbers\Users\Users\Model\User\Types',
                'method' => 'save_insert_new',
                'tenants_mode' => 'everyone',
            ],
            'data' => [
                [
                    'um_usrtype_id' => 10,
                    'um_usrtype_name' => 'Personal',
                    'um_usrtype_inactive' => 0
                ],
                [
                    'um_usrtype_id' => 20,
                    'um_usrtype_name' => 'Business',
                    'um_usrtype_inactive' => 0
                ],
                [
                    'um_usrtype_id' => 30,
                    'um_usrtype_name' => 'API User',
                    'um_usrtype_inactive' => 0,
                    'um_usrtype_api' => 1,
                ],
                [
                    'um_usrtype_id' => 40,
                    'um_usrtype_name' => 'Gamer',
                    'um_usrtype_inactive' => 0,
                ],
                // AI
                [
                    'um_usrtype_id' => 50,
                    'um_usrtype_name' => 'A/I Assistant',
                    'um_usrtype_inactive' => 0,
                ],
                // audiences / contacts
                [
                    'um_usrtype_id' => 200,
                    'um_usrtype_name' => 'Audiences / Contacts',
                    'um_usrtype_inactive' => 0,
                ],
            ]
        ],
        'ai_assistant_user' => [
            'options' => [
                'pk' => ['um_user_tenant_id', 'um_user_id'],
                'model' => '\Numbers\Users\Users\Model\Users',
                'method' => 'save_insert_new',
                'tenants_mode' => 'everyone',
            ],
            'data' => [
                [
                    'um_user_tenant_id' => null,
                    'um_user_id' => '::id::AI_ASSISTANT',
                    'um_user_code' => 'AI_ASSISTANT',
                    'um_user_type_id' => 50,
                    'um_user_name' => 'A/I Assistant',
                    'um_user_company' => null,
                    'um_user_title' => null,
                    'um_user_first_name' => null,
                    'um_user_last_name' => null,
                    'um_user_hold' => 0,
                    'um_user_inactive' => 0
                ],
            ]
        ],
        'role_types' => [
            'options' => [
                'pk' => ['um_roltype_id'],
                'model' => '\Numbers\Users\Users\Model\Role\Types',
                'method' => 'save'
            ],
            'data' => [
                [
                    'um_roltype_id' => 10,
                    'um_roltype_name' => 'Abstract Role',
                    'um_roltype_inactive' => 0
                ],
                [
                    'um_roltype_id' => 20,
                    'um_roltype_name' => 'Job Role',
                    'um_roltype_inactive' => 0
                ],
                [
                    'um_roltype_id' => 30,
                    'um_roltype_name' => 'Duty Role',
                    'um_roltype_inactive' => 0
                ],
                [
                    'um_roltype_id' => 40,
                    'um_roltype_name' => 'Data Role',
                    'um_roltype_inactive' => 0
                ],
                [
                    'um_roltype_id' => 50,
                    'um_roltype_name' => 'API Role',
                    'um_roltype_inactive' => 0
                ]
            ]
        ],
        'security_questions' => [
            'options' => [
                'pk' => ['um_secquestion_name'],
                'model' => '\Numbers\Users\Users\Model\Security\Questions',
                'method' => 'save'
            ],
            'data' => [
                [
                    'um_secquestion_name' => 'What was the house number and street name you lived in as a child?',
                    'um_secquestion_inactive' => 0
                ],
                [
                    'um_secquestion_name' => 'What were the last four digits of your childhood telephone number?',
                    'um_secquestion_inactive' => 0
                ],
                [
                    'um_secquestion_name' => 'What primary school did you attend?',
                    'um_secquestion_inactive' => 0
                ],
                [
                    'um_secquestion_name' => 'In what town or city was your first full time job?',
                    'um_secquestion_inactive' => 0
                ],
                [
                    'um_secquestion_name' => 'In what town or city did you meet your spouse/partner?',
                    'um_secquestion_inactive' => 0
                ],
                [
                    'um_secquestion_name' => 'What is the middle name of your oldest child?',
                    'um_secquestion_inactive' => 0
                ],
                [
                    'um_secquestion_name' => 'What are the last five digits of your driver\'s licence number?',
                    'um_secquestion_inactive' => 0
                ],
                [
                    'um_secquestion_name' => 'What is your grandmother\'s (on your mother\'s side) maiden name?',
                    'um_secquestion_inactive' => 0
                ],
                [
                    'um_secquestion_name' => 'What is your spouse or partner\'s mother\'s maiden name?',
                    'um_secquestion_inactive' => 0
                ],
                [
                    'um_secquestion_name' => 'In what town or city did your mother and father meet?',
                    'um_secquestion_inactive' => 0
                ],
            ]
        ],
        'features' => [
            'options' => [
                'pk' => ['sm_feature_code'],
                'model' => '\Numbers\Backend\System\Modules\Model\Collection\Module\Features',
                'method' => 'save'
            ],
            'data' => [
                [
                    'sm_feature_module_code' => 'UM',
                    'sm_feature_code' => 'UM::RBAC',
                    'sm_feature_type' => 10,
                    'sm_feature_name' => 'U/M RBAC',
                    'sm_feature_icon' => 'fa-regular fa-user-circle',
                    'sm_feature_activation_model' => null,
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'ON',
                            'sm_mdldep_child_feature_code' => 'ON::ORGANIZATIONS'
                        ]
                    ]
                ],
                [
                    'sm_feature_module_code' => 'UM',
                    'sm_feature_code' => 'UM::USERS',
                    'sm_feature_type' => 10,
                    'sm_feature_name' => 'U/M Users',
                    'sm_feature_icon' => 'fa-solid fa-users',
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_activation_model' => null,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'ON',
                            'sm_mdldep_child_feature_code' => 'ON::ORGANIZATIONS'
                        ],
                        [
                            'sm_mdldep_child_module_code' => 'UM',
                            'sm_mdldep_child_feature_code' => 'UM::RBAC'
                        ]
                    ]
                ],
                [
                    'sm_feature_module_code' => 'UM',
                    'sm_feature_code' => 'UM::TEAMS',
                    'sm_feature_type' => 10,
                    'sm_feature_name' => 'U/M Teams',
                    'sm_feature_icon' => 'fa-solid fa-sitemap',
                    'sm_feature_activation_model' => null,
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'UM',
                            'sm_mdldep_child_feature_code' => 'UM::USERS'
                        ]
                    ]
                ],
                [
                    'sm_feature_module_code' => 'UM',
                    'sm_feature_code' => 'UM::REALMS',
                    'sm_feature_type' => 10,
                    'sm_feature_name' => 'U/M Realms',
                    'sm_feature_icon' => 'fa-solid fa-user-circle',
                    'sm_feature_activation_model' => null,
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'UM',
                            'sm_mdldep_child_feature_code' => 'UM::USERS'
                        ]
                    ]
                ],
                [
                    'sm_feature_module_code' => 'UM',
                    'sm_feature_code' => 'UM::DOMAINS',
                    'sm_feature_type' => 10,
                    'sm_feature_name' => 'U/M Domains',
                    'sm_feature_icon' => 'fa-solid fa-user-lock',
                    'sm_feature_activation_model' => null,
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'UM',
                            'sm_mdldep_child_feature_code' => 'UM::USERS'
                        ]
                    ]
                ],
                [
                    'sm_feature_module_code' => 'UM',
                    'sm_feature_code' => 'UM::CLASSIFICATIONS',
                    'sm_feature_type' => 10,
                    'sm_feature_name' => 'U/M Classifications',
                    'sm_feature_icon' => 'fa-brands fa-diaspora',
                    'sm_feature_activation_model' => null,
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'UM',
                            'sm_mdldep_child_feature_code' => 'UM::USERS'
                        ]
                    ]
                ],
                [
                    'sm_feature_module_code' => 'UM',
                    'sm_feature_code' => 'UM::RESOURCES',
                    'sm_feature_type' => 10,
                    'sm_feature_name' => 'U/M Resources',
                    'sm_feature_icon' => 'fa-solid fa-cubes',
                    'sm_feature_activation_model' => null,
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'UM',
                            'sm_mdldep_child_feature_code' => 'UM::USERS'
                        ]
                    ]
                ],
                [
                    'sm_feature_module_code' => 'UM',
                    'sm_feature_code' => 'UM::USER_BECOME',
                    'sm_feature_type' => 40,
                    'sm_feature_name' => 'U/M User Become',
                    'sm_feature_icon' => 'fa-solid fa-eye',
                    'sm_feature_activation_model' => null,
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'UM',
                            'sm_mdldep_child_feature_code' => 'UM::USERS'
                        ]
                    ]
                ],
                [
                    'sm_feature_module_code' => 'UM',
                    'sm_feature_code' => 'UM::MY_PASSWORDS',
                    'sm_feature_type' => 10,
                    'sm_feature_name' => 'U/M My Password Storage',
                    'sm_feature_icon' => 'fa-solid fa-star-of-life',
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_activation_model' => null,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'UM',
                            'sm_mdldep_child_feature_code' => 'UM::USERS'
                        ]
                    ]
                ],
                [
                    'sm_feature_module_code' => 'UM',
                    'sm_feature_code' => 'UM::CHANNELS',
                    'sm_feature_type' => 10,
                    'sm_feature_name' => 'U/M Channels',
                    'sm_feature_icon' => 'fa-brands fa-stack-exchange',
                    'sm_feature_activated_by_default' => 1,
                    'sm_feature_activation_model' => null,
                    'sm_feature_inactive' => 0,
                    '\Numbers\Backend\System\Modules\Model\Module\Dependencies' => [
                        [
                            'sm_mdldep_child_module_code' => 'UM',
                            'sm_mdldep_child_feature_code' => 'UM::USERS'
                        ]
                    ]
                ],
            ]
        ],
        /*
        'roles' => [
            'options' => [
                'pk' => ['um_role_tenant_id', 'um_role_id'],
                'model' => '\Numbers\Users\Users\Model\Roles',
                'method' => 'save_insert_new'
            ],
            'data' => [
                [
                    'um_role_tenant_id' => 2, // to default tenant
                    'um_role_id' => '::id::DEFAULT',
                    'um_role_code' => 'DEFAULT',
                    'um_role_type_id' => 20,
                    'um_role_name' => 'Default Role',
                    'um_role_global' => 0,
                    'um_role_super_admin' => 0,
                    'um_role_icon' => 'fa-brands fa-adn',
                    'um_role_weight' => 1,
                    'um_role_inactive' => 0
                ],
            ]
        ]
        */
    ];
}
