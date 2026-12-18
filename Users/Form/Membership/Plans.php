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

class Plans extends Base
{
    public $form_link = 'um_membership_plans';
    public $module_code = 'UM';
    public $title = 'U/M Membership Plans Form';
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
        'tabs' => ['default_row_type' => 'grid', 'order' => 500, 'type' => 'tabs'],
        'buttons' => ['default_row_type' => 'grid', 'order' => 900],
        'pricing_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Membership\Plan\Prices',
            'details_pk' => ['um_membershplprice_id'],
            'details_autoincrement' => ['um_membershplprice_id'],
            'required' => true,
            'order' => 35001,
        ],
        'features_container' => [
            'type' => 'details',
            'details_rendering_type' => 'table',
            'details_new_rows' => 1,
            'details_key' => '\Numbers\Users\Users\Model\Membership\Plan\Features',
            'details_pk' => ['um_membershplfeature_id'],
            'details_autoincrement' => ['um_membershplfeature_id'],
            'required' => true,
            'order' => 35002,
        ],
    ];
    public $rows = [
        'tabs' => [
            'general' => ['order' => 100, 'label_name' => 'General'],
            'features' => ['order' => 200, 'label_name' => 'Features'],
            'pricing' => ['order' => 300, 'label_name' => 'Prices'],
        ],
    ];
    public $elements = [
        'top' => [
            'um_membershplan_code' => [
                'um_membershplan_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Code', 'domain' => 'code', 'null' => true, 'required' => 'c', 'percent' => 95, 'navigation' => true],
                'um_membershplan_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'um_membershplan_name' => [
                'um_membershplan_name' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 100, 'required' => true],
            ],
        ],
        'tabs' => [
            'general' => [
                'general' => ['container' => 'general_container', 'order' => 100],
            ],
            'features' => [
                'features' => ['container' => 'features_container', 'order' => 100],
            ],
            'pricing' => [
                'pricing' => ['container' => 'pricing_container', 'order' => 100],
            ],
        ],
        'general_container' => [
            'um_membershplan_um_memberspgroup_code' => [
                'um_membershplan_um_memberspgroup_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Group', 'domain' => 'code', 'null' => true, 'required' => true, 'percent' => 100, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\Model\Membership\Groups::optionsActive'],
            ],
            'um_membershplan_module_code' => [
                'um_membershplan_module_code' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Module', 'domain' => 'module_code', 'null' => true, 'required' => true, 'percent' => 50, 'method' => 'select', 'options_model' => '\Numbers\Backend\System\Modules\Model\Modules'],
                'um_membershplan_order' => ['order' => 2, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'required' => true, 'percent' => 50],
            ],
            'um_membershplan_description' => [
                'um_membershplan_description' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Description', 'domain' => 'description', 'null' => true, 'method' => 'textarea', 'rows' => 3],
            ]
        ],
        'features_container' => [
            'row1' => [
                'um_membershplfeature_name' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Name', 'domain' => 'name', 'null' => true, 'required' => true, 'percent' => 50],
                'um_membershplfeature_group' => ['order' => 2, 'label_name' => 'Group', 'domain' => 'name', 'null' => true, 'required' => false, 'percent' => 45, 'placeholder' => 'Group'],
                'um_membershplfeature_inactive' => ['order' => 3, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'row2' => [
                'um_membershplfeature_icon' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Icon', 'domain' => 'icon', 'null' => true, 'percent' => 50],
                'um_membershplfeature_order' => ['order' => 2, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'required' => true, 'percent' => 45],
                'um_membershplfeature_greyed' => ['order' => 3, 'label_name' => 'Greyed', 'type' => 'boolean', 'percent' => 5],
            ],
            'row3' => [
                'um_membershplfeature_description' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Description', 'domain' => 'description', 'null' => true, 'method' => 'textarea', 'rows' => 3],
            ],
            self::HIDDEN => [
                'um_membershplfeature_id' => ['label_name' => 'Detail #', 'domain' => 'detail_id', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'pricing_container' => [
            'row1' => [
                'um_membershplprice_um_memshplprpertype_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Period', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PricePeriodTypes', 'options_options' => ['i18n' => 'skip_sorting']],
                'um_membershplprice_um_memshplprmdltype_code' => ['order' => 2, 'label_name' => 'Model', 'domain' => 'group_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PriceModelTypes', 'options_options' => ['i18n' => 'skip_sorting']],
                'um_membershplprice_cy_currency_code' => ['order' => 3, 'label_name' => 'Currency', 'domain' => 'currency_code', 'null' => true, 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Countries\Currencies\Model\Currencies'],
                'um_membershplprice_plan_amount' => ['order' => 4, 'label_name' => 'Plan Amount', 'domain' => 'amount', 'null' => true, 'percent' => 15],
                'um_membershplprice_order' => ['order' => 5, 'label_name' => 'Order', 'domain' => 'order', 'null' => true, 'required' => true, 'percent' => 10],
            ],
            'row2' => [
                'um_membershplprice_um_memshplprdistype_code' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Discount Type', 'domain' => 'group_code', 'null' => true, 'default' => 'NONE', 'required' => true, 'percent' => 25, 'method' => 'select', 'options_model' => '\Numbers\Users\Users\Model\Membership\Plan\Price\PriceDiscountTypes'],
                'um_membershplprice_discount_amount' => ['order' => 2, 'label_name' => 'Discount Amount', 'domain' => 'amount', 'default' => '0.00', 'percent' => 15],
                'um_membershplprice_discount_duration' => ['order' => 3, 'label_name' => 'Discount Duration', 'domain' => 'duration', 'default' => 0, 'percent' => 15],
                'um_membershplprice_discount_description' => ['order' => 4, 'label_name' => 'Discount Description', 'domain' => 'description', 'null' => true, 'percent' => 45],
                'um_membershplprice_inactive' => ['order' => 5, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            self::HIDDEN => [
                'um_membershplprice_id' => ['label_name' => 'Detail #', 'domain' => 'detail_id', 'null' => true, 'method' => 'hidden'],
            ]
        ],
        'buttons' => [
            self::BUTTONS => self::BUTTONS_DATA_GROUP
        ]
    ];
    public $collection = [
        'name' => 'UM Membership Plans',
        'model' => '\Numbers\Users\Users\Model\Membership\Plans',
        'details' => [
            '\Numbers\Users\Users\Model\Membership\Plan\Prices' => [
                'name' => 'UM Membership Plan Prices',
                'pk' => ['um_membershplprice_tenant_id', 'um_membershplprice_um_membershplan_code', 'um_membershplprice_id'],
                'type' => '1M',
                'map' => ['um_membershplan_tenant_id' => 'um_membershplprice_tenant_id', 'um_membershplan_code' => 'um_membershplprice_um_membershplan_code']
            ],
            '\Numbers\Users\Users\Model\Membership\Plan\Features' => [
                'name' => 'UM Membership Plan Features',
                'pk' => ['um_membershplfeature_tenant_id', 'um_membershplfeature_um_membershplan_code', 'um_membershplfeature_id'],
                'type' => '1M',
                'map' => ['um_membershplan_tenant_id' => 'um_membershplfeature_tenant_id', 'um_membershplan_code' => 'um_membershplfeature_um_membershplan_code']
            ],
        ]
    ];

    public function validate(\Object\Form\Base & $form)
    {
        $form->validateQuickRequired('um_membershplan_code');
    }
}
