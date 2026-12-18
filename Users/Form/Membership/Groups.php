<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Form\Membership;

use Object\Form\Wrapper\Base;

class Groups extends Base
{
    public $form_link = 'um_membership_groups';
    public $module_code = 'UM';
    public $title = 'U/M Membership Groups Form';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'back' => true,
            'new' => true,
            'import' => true
        ]
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900]
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            'um_memberspgroup_code' => [
                'um_memberspgroup_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code', 'null' => true, 'required' => 'c', 'percent' => 95, 'navigation' => true],
                'um_memberspgroup_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'um_memberspgroup_name' => [
                'um_memberspgroup_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
            'um_memberspgroup_module_code' => [
                'um_memberspgroup_module_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Module', 'domain' => 'module_code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Modules'],
                'um_memberspgroup_order' => ['order' => 2, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'required' => true, 'percent' => 50],
            ],
            'um_memberspgroup_description' => [
                'um_memberspgroup_description' => ['order' => 1, 'row_order' => 400, 'label_name' => 'Description', 'domain' => 'description', 'null' => true, 'method' => 'textarea', 'rows' => 3],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'UM Membership Groups',
        'model' => '\Numbers\Users\Users\Model\Membership\Groups'
    ];

    public function validate(\Object\Form\Base & $form)
    {
        $form->validateQuickRequired('um_memberspgroup_code');
    }
}
