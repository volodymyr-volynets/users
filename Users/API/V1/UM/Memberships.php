<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\API\V1\UM;

use Helper\Constant\HTTPConstants;
use Numbers\Users\APIs\Model\BearerTokens;
use Numbers\Users\Users\Helper\User\Notifications;
use Numbers\Users\Users\Model\Users;
use Numbers\Users\Users\Model\User\Authorize;
use Object\Controller\API;
use Numbers\Users\Users\Model\Membership\Groups;
use Numbers\Countries\Currencies\Model\Currencies;
use Numbers\Users\Users\Model\Collection\MembershipPlans;
use Numbers\Users\Users\Model\Membership\Plan\Price\PriceDiscountTypes;
use Numbers\Users\Users\Model\Membership\Plan\Price\PriceModelTypes;
use Numbers\Users\Users\Model\Membership\Plan\Price\PricePeriodTypes;
use Numbers\Users\Users\Model\Membership\Plan\Prices;
use Numbers\Users\Users\Model\Membership\Plan\Submissions;

class Memberships extends API
{
    public $group = ['UM', 'Operations', 'User Management'];
    public $name = 'U/M Memberships (API V1)';
    public $version = 'V1';
    public $base_url = '/API/V1/UM/Memberships';
    public $tenant = true;
    public $module = false;
    public $acl = [
        'public' => true,
        'authorized' => true,
        'permission' => false,
    ];

    public $loc = [];

    /**
     * Routes
     */
    public function routes()
    {
        \Route::api($this->name, $this->base_url, self::class, $this->route_options)
            ->acl('Public');
    }

    /**
     * Get Plans API
     */
    public $postGetPlans_name = 'Get membership plans';
    public $postGetPlans_description = 'Use this API to get membership plans.';
    public $postGetPlans_columns = [
        'um_memberspgroup_code' => ['required' => true, 'name' => 'Plan Group', 'domain' => 'code[]'],
        // other
        'bearer_token' => ['required' => true, 'name' => 'Bearer Token', 'domain' => 'token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $postGetPlans_result_danger = \Validator::RESULT_DANGER;
    public $postGetPlans_result_success = Authorize::RESULT_SUCCESS;
    public function postGetPlans()
    {
        $result = [
            'success' => false,
            'error' => [],
            'groups' => [],
            'plans' => [],
            'plan_currencies' => [],
            'plan_period_types' => [],
            'plan_model_types' => [],
            'plan_discount_types' => [],
        ];
        $result['groups'] = Groups::getStatic([
            'where' => [
                'um_memberspgroup_tenant_id' => \Tenant::id(),
                'um_memberspgroup_code' => $this->values['um_memberspgroup_code'],
            ],
            'pk' => ['um_memberspgroup_code']
        ]);
        $plans = MembershipPlans::getStatic([
            'where' => [
                'um_membershplan_tenant_id' => \Tenant::id(),
                'um_membershplan_um_memberspgroup_code' => $this->values['um_memberspgroup_code'],
            ],
        ])['data'];
        array_key_sort($plans, ['um_membershplan_order' => SORT_ASC]);
        pk(['um_membershplan_um_memberspgroup_code', 'um_membershplan_code'], $plans);
        $currencies = [];
        $period_types = [];
        foreach ($plans as $k => $v) {
            foreach ($v as $k2 => $v2) {
                foreach ($v2['\Numbers\Users\Users\Model\Membership\Plan\Prices'] as $k3 => $v3) {
                    $currencies[$v3['um_membershplprice_cy_currency_code']] = $v3['um_membershplprice_cy_currency_code'];
                    $period_types[$v3['um_membershplprice_um_memshplprpertype_code']] = $v3['um_membershplprice_um_memshplprpertype_code'];
                }
            }
        }
        $result['plans'] = $plans;
        $result['plan_currencies'] = Currencies::getStatic([
            'where' => [
                'cy_currency_tenant_id' => \Tenant::id(),
                'cy_currency_code' => array_values($currencies),
            ],
            'pk' => ['cy_currency_code']
        ]);
        $result['plan_period_types'] = PricePeriodTypes::optionsStatic();
        foreach ($result['plan_period_types'] as $k => $v) {
            if (empty($period_types[$k])) {
                unset($result['plan_period_types'][$k]);
            }
        }
        $result['plan_model_types'] = PriceModelTypes::optionsStatic();
        $result['plan_discount_types'] = PriceDiscountTypes::optionsStatic();
        $result['success'] = true;
        return $this->finish($result['success'] ? HTTPConstants::Status200OK : HTTPConstants::Status400BadRequest, $result);
    }

    /**
     * Get Plans API
     */
    public $postUpdatePlan_name = 'Update membership plan';
    public $postUpdatePlan_description = 'Use this API to update membership plan.';
    public $postUpdatePlan_columns = [
        'um_memberspgroup_code' => ['required' => true, 'name' => 'Group', 'domain' => 'code', 'loc' => 'NF.Form.Group'],
        'um_membershplan_code' => ['required' => true, 'name' => 'Plan', 'domain' => 'code', 'loc' => 'NF.Form.Plan'],
        'um_membershplprice_id' => ['required' => true, 'name' => 'Detail #', 'domain' => 'detail_id', 'loc' => 'NF.Form.DetailID'],
        'um_user_id' => ['required' => true, 'name' => 'User #', 'domain' => 'user_id'],
        // other
        'bearer_token' => ['required' => true, 'name' => 'Bearer Token', 'domain' => 'token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $postUpdatePlan_result_danger = \Validator::RESULT_DANGER;
    public $postUpdatePlan_result_success = Authorize::RESULT_SUCCESS;
    public function postUpdatePlan()
    {
        $detail = Prices::getSingleStatic([
            'where' => [
                'um_membershplprice_tenant_id' => \Tenant::id(),
                'um_membershplprice_um_membershplan_code' => $this->values['um_membershplan_code'],
                'um_membershplprice_id' => $this->values['um_membershplprice_id']
            ]
        ]);
        $last_submission_id = Submissions::queryBuilderStatic()->select()
            ->columns([
                'um_membershplsubm_id_max' => 'MAX(um_membershplsubm_id)'
            ])
            ->whereMultiple('AND', [
                'um_membershplsubm_tenant_id' => \Tenant::id(),
                'um_membershplsubm_um_user_id' => $this->values['um_user_id'],
            ])
            ->query(null)['rows'][0]['um_membershplsubm_id_max'] ?? null;
        if (empty($detail)) {
            return $this->finish(HTTPConstants::Status400BadRequest, [
                'success' => false,
                'error' => [loc('NF.Error.InvalidValues', 'Invalid value(s)!')]
            ]);
        }
        $result = Submissions::collectionStatic()->merge([
            'um_membershplsubm_tenant_id' => \Tenant::id(),
            'um_membershplsubm_um_user_id' => $this->values['um_user_id'],
            // plan details
            'um_membershplsubm_um_membershplan_code' => $this->values['um_membershplan_code'],
            'um_membershplsubm_um_memberspgroup_code' => $this->values['um_memberspgroup_code'],
            'um_membershplsubm_um_membershplprice_id' => $this->values['um_membershplprice_id'],
            'um_membershplsubm_um_memshplprpertype_code' => $detail['um_membershplprice_um_memshplprpertype_code'],
            'um_membershplsubm_um_memshplprmdltype_code' => $detail['um_membershplprice_um_memshplprmdltype_code'],
            'um_membershplsubm_cy_currency_code' => $detail['um_membershplprice_cy_currency_code'],
            'um_membershplsubm_plan_amount' => $detail['um_membershplprice_plan_amount'],
            'um_membershplsubm_order' => $detail['um_membershplprice_order'],
            // discount
            'um_membershplsubm_discount_amount' => $detail['um_membershplprice_discount_amount'],
            'um_membershplsubm_um_memshplprdistype_code' => $detail['um_membershplprice_um_memshplprdistype_code'],
            'um_membershplsubm_discount_duration' => $detail['um_membershplprice_discount_duration'],
            'um_membershplsubm_discount_description' => $detail['um_membershplprice_discount_description'],
            // dates
            'um_membershplsubm_effective_from' => \Format::now('date'),
            'um_membershplsubm_effective_to' => null,
            // other
            'um_membershplsubm_inactive' => 0
        ]);
        if ($result['success']) {
            // update last submission
            if (!empty($last_submission_id)) {
                $last_result = Submissions::collectionStatic()->merge([
                    'um_membershplsubm_tenant_id' => \Tenant::id(),
                    'um_membershplsubm_id' => $last_submission_id,
                    'um_membershplsubm_effective_to' => \Format::now('date'),
                ]);
                if (!$last_result['success']) {
                    return $this->finish(HTTPConstants::Status400BadRequest, $last_result);
                }
            }
            // update users
            $user_update = \Numbers\Users\Users\Model\User\Memberships::queryBuilderStatic()->delete()
                ->whereMultiple('AND', [
                    'um_usrmembership_tenant_id' => \Tenant::id(),
                    'um_usrmembership_user_id' => $this->values['um_user_id'],
                    'um_usrmembership_um_memberspgroup_code' => $this->values['um_memberspgroup_code'],
                ])
                ->query(null);
            if (!$user_update['success']) {
                return $this->finish(HTTPConstants::Status400BadRequest, $user_update);
            }
            $user_membership = \Numbers\Users\Users\Model\User\Memberships::collectionStatic()->merge([
                'um_usrmembership_tenant_id' => \Tenant::id(),
                'um_usrmembership_user_id' => $this->values['um_user_id'],
                'um_usrmembership_um_memberspgroup_code' => $this->values['um_memberspgroup_code'],
                'um_usrmembership_um_membershplan_code' => $this->values['um_membershplan_code'],
                'um_usrmembership_um_membershplprice_id' => $this->values['um_membershplprice_id'],
                'um_usrmembership_effective_from' => \Format::now('date'),
                'um_usrmembership_effective_to' => null,
                'um_usrmembership_inactive' => 0
            ]);
            if (!$user_membership['success']) {
                return $this->finish(HTTPConstants::Status400BadRequest, $user_membership);
            }
        }
        return $this->finish($result['success'] ? HTTPConstants::Status200OK : HTTPConstants::Status400BadRequest, $result);
    }
}
