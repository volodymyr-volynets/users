<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\User;

use Object\ActiveRecord;

class MembershipsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Memberships::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['um_usrmembership_tenant_id','um_usrmembership_user_id','um_usrmembership_um_memberspgroup_code','um_usrmembership_um_membershplan_code','um_usrmembership_um_membershplprice_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_usrmembership_tenant_id = null {
        get => $this->um_usrmembership_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_tenant_id', $value);
            $this->um_usrmembership_tenant_id = $value;
        }
    }

    /**
     * User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $um_usrmembership_user_id = null {
        get => $this->um_usrmembership_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_user_id', $value);
            $this->um_usrmembership_user_id = $value;
        }
    }

    /**
     * Group Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $um_usrmembership_um_memberspgroup_code = null {
        get => $this->um_usrmembership_um_memberspgroup_code;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_um_memberspgroup_code', $value);
            $this->um_usrmembership_um_memberspgroup_code = $value;
        }
    }

    /**
     * Plan Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $um_usrmembership_um_membershplan_code = null {
        get => $this->um_usrmembership_um_membershplan_code;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_um_membershplan_code', $value);
            $this->um_usrmembership_um_membershplan_code = $value;
        }
    }

    /**
     * Plan Detail #
     *
     *
     *
     * {domain{detail_id}}
     *
     * @var int|null Domain: detail_id Type: integer
     */
    public int|null $um_usrmembership_um_membershplprice_id = null {
        get => $this->um_usrmembership_um_membershplprice_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_um_membershplprice_id', $value);
            $this->um_usrmembership_um_membershplprice_id = $value;
        }
    }

    /**
     * Effective From
     *
     *
     *
     *
     *
     * @var string|null Type: date
     */
    public string|null $um_usrmembership_effective_from = null {
        get => $this->um_usrmembership_effective_from;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_effective_from', $value);
            $this->um_usrmembership_effective_from = $value;
        }
    }

    /**
     * Effective To
     *
     *
     *
     *
     *
     * @var string|null Type: date
     */
    public string|null $um_usrmembership_effective_to = null {
        get => $this->um_usrmembership_effective_to;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_effective_to', $value);
            $this->um_usrmembership_effective_to = $value;
        }
    }

    /**
     * Inactive
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $um_usrmembership_inactive = 0 {
        get => $this->um_usrmembership_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_inactive', $value);
            $this->um_usrmembership_inactive = $value;
        }
    }

    /**
     * Inserted Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $um_usrmembership_inserted_timestamp = null {
        get => $this->um_usrmembership_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_inserted_timestamp', $value);
            $this->um_usrmembership_inserted_timestamp = $value;
        }
    }

    /**
     * Inserted User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $um_usrmembership_inserted_user_id = null {
        get => $this->um_usrmembership_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_inserted_user_id', $value);
            $this->um_usrmembership_inserted_user_id = $value;
        }
    }

    /**
     * Updated Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $um_usrmembership_updated_timestamp = null {
        get => $this->um_usrmembership_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_updated_timestamp', $value);
            $this->um_usrmembership_updated_timestamp = $value;
        }
    }

    /**
     * Updated User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $um_usrmembership_updated_user_id = null {
        get => $this->um_usrmembership_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrmembership_updated_user_id', $value);
            $this->um_usrmembership_updated_user_id = $value;
        }
    }
}
