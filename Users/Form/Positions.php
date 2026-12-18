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

class Positions extends Base
{
    public $form_link = 'um_positions';
    public $module_code = 'UM';
    public $title = 'U/M Positions Form';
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
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
    ];

    public $rows = [];
    public $elements = [
        'top' => [
            'um_position_id' => [
                'um_position_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Role #', 'domain' => 'role_id_sequence', 'percent' => 50, 'required' => 'c', 'navigation' => true],
                'um_position_code' => ['order' => 2, 'label_name' => 'Code', 'domain' => 'group_code', 'percent' => 50, 'required' => 'c', 'navigation' => true],
                'um_position_inactive' => ['order' => 5, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 15]
            ],
            'um_position_name' => [
                'um_position_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 95, 'required' => true],
                '__avatar' => ['order' => 2, 'label_name' => 'Avatar', 'type' => 'text', 'percent' => 5, 'custom_renderer' => 'self::renderAvatar'],
            ],
            'um_position_weight' => [
                'um_position_weight' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Weight', 'type' => 'integer', 'null' => true, 'required' => true, 'percent' => 25],
                'um_position_sm_secclearlevel_id' => ['order' => 2, 'label_name' => 'Clearance Level', 'domain' => 'clearance_level_id', 'null' => true, 'default' => null, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Security\ClearanceLevels', 'options_options' => ['i18n' => 'skip_sorting']],
                'um_position_um_positlevel_code' => ['order' => 3, 'label_name' => 'Level', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\Model\Position\PositionLevels', 'options_options' => ['i18n' => 'skip_sorting']],
            ],
            'um_position_department_id' => [
                'um_position_on_sbu_id' => ['order' => 1, 'row_order' => 400, 'label_name' => 'SBU', 'domain' => 'sbu_id', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Users\Organizations\Model\StrategicBusinessUnits::optionsActive', 'searchable' => true, 'onchange' => 'this.form.submit();'],
                'um_position_on_department_id' => ['order' => 2, 'label_name' => 'Department', 'domain' => 'department_id', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Users\Organizations\Model\Departments::optionsActive', 'searchable' => true, 'options_depends' => ['on_department_sbu_id' => 'um_position_on_sbu_id']],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'UM Positions',
        'model' => '\Numbers\Users\Users\Model\Positions',
    ];

    public function validate(& $form)
    {
        // generate new sequence
        if (empty($form->values['um_position_code'])) {
            $form->values['um_position_code'] = Sequence::nextval('DEFAULT', 'POS', 'UM', \Tenant::id(), true);
        }
    }

    public function renderAvatar(& $form, & $options, & $value, & $neighbouring_values)
    {
        // check if we have permissions
        if (!empty($form->values['um_position_name'])) {
            return Colors::renderAvatar($form->values['um_position_name'], 'role', false) . ' ' . Colors::renderAvatar($form->values['um_position_name'], 'role', true);
        } else {
            return '';
        }
    }
}
