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

class MembershipPlans extends Collection
{
    public $data = [
        'name' => 'UM Membership Plans',
        'model' => '\Numbers\Users\Users\Model\Membership\Plans',
        'pk' => ['um_membershplan_tenant_id', 'um_membershplan_code'],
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
}
