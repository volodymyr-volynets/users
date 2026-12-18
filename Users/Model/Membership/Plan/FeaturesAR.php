<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Membership\Plan;

use Object\ActiveRecord;

class FeaturesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Features::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['um_membershplfeature_tenant_id','um_membershplfeature_um_membershplan_code','um_membershplfeature_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_membershplfeature_tenant_id = null {
        get => $this->um_membershplfeature_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_tenant_id', $value);
            $this->um_membershplfeature_tenant_id = $value;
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
    public string|null $um_membershplfeature_um_membershplan_code = null {
        get => $this->um_membershplfeature_um_membershplan_code;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_um_membershplan_code', $value);
            $this->um_membershplfeature_um_membershplan_code = $value;
        }
    }

    /**
     * Detail #
     *
     *
     *
     * {domain{detail_id}}
     *
     * @var int|null Domain: detail_id Type: integer
     */
    public int|null $um_membershplfeature_id = null {
        get => $this->um_membershplfeature_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_id', $value);
            $this->um_membershplfeature_id = $value;
        }
    }

    /**
     * Group
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $um_membershplfeature_group = null {
        get => $this->um_membershplfeature_group;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_group', $value);
            $this->um_membershplfeature_group = $value;
        }
    }

    /**
     * Icon
     *
     *
     *
     * {domain{icon}}
     *
     * @var string|null Domain: icon Type: varchar
     */
    public string|null $um_membershplfeature_icon = null {
        get => $this->um_membershplfeature_icon;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_icon', $value);
            $this->um_membershplfeature_icon = $value;
        }
    }

    /**
     * Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $um_membershplfeature_name = null {
        get => $this->um_membershplfeature_name;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_name', $value);
            $this->um_membershplfeature_name = $value;
        }
    }

    /**
     * Description
     *
     *
     *
     * {domain{description}}
     *
     * @var string|null Domain: description Type: varchar
     */
    public string|null $um_membershplfeature_description = null {
        get => $this->um_membershplfeature_description;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_description', $value);
            $this->um_membershplfeature_description = $value;
        }
    }

    /**
     * Greyed
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $um_membershplfeature_greyed = 0 {
        get => $this->um_membershplfeature_greyed;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_greyed', $value);
            $this->um_membershplfeature_greyed = $value;
        }
    }

    /**
     * Order
     *
     *
     *
     * {domain{order}}
     *
     * @var int|null Domain: order Type: integer
     */
    public int|null $um_membershplfeature_order = 0 {
        get => $this->um_membershplfeature_order;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_order', $value);
            $this->um_membershplfeature_order = $value;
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
    public int|null $um_membershplfeature_inactive = 0 {
        get => $this->um_membershplfeature_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_inactive', $value);
            $this->um_membershplfeature_inactive = $value;
        }
    }

    /**
     * Optimistic Lock
     *
     *
     *
     * {domain{optimistic_lock}}
     *
     * @var string|null Domain: optimistic_lock Type: timestamp
     */
    public string|null $um_membershplfeature_optimistic_lock = 'now()' {
        get => $this->um_membershplfeature_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_optimistic_lock', $value);
            $this->um_membershplfeature_optimistic_lock = $value;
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
    public string|null $um_membershplfeature_inserted_timestamp = null {
        get => $this->um_membershplfeature_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_inserted_timestamp', $value);
            $this->um_membershplfeature_inserted_timestamp = $value;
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
    public int|null $um_membershplfeature_inserted_user_id = null {
        get => $this->um_membershplfeature_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_inserted_user_id', $value);
            $this->um_membershplfeature_inserted_user_id = $value;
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
    public string|null $um_membershplfeature_updated_timestamp = null {
        get => $this->um_membershplfeature_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_updated_timestamp', $value);
            $this->um_membershplfeature_updated_timestamp = $value;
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
    public int|null $um_membershplfeature_updated_user_id = null {
        get => $this->um_membershplfeature_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplfeature_updated_user_id', $value);
            $this->um_membershplfeature_updated_user_id = $value;
        }
    }
}
