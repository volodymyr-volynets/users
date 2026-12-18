<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Membership;

use Object\ActiveRecord;

class PlansAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Plans::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['um_membershplan_tenant_id','um_membershplan_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_membershplan_tenant_id = null {
        get => $this->um_membershplan_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_tenant_id', $value);
            $this->um_membershplan_tenant_id = $value;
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
    public string|null $um_membershplan_code = null {
        get => $this->um_membershplan_code;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_code', $value);
            $this->um_membershplan_code = $value;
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
    public string|null $um_membershplan_um_memberspgroup_code = null {
        get => $this->um_membershplan_um_memberspgroup_code;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_um_memberspgroup_code', $value);
            $this->um_membershplan_um_memberspgroup_code = $value;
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
    public string|null $um_membershplan_name = null {
        get => $this->um_membershplan_name;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_name', $value);
            $this->um_membershplan_name = $value;
        }
    }

    /**
     * Module Code
     *
     *
     *
     * {domain{module_code}}
     *
     * @var string|null Domain: module_code Type: char
     */
    public string|null $um_membershplan_module_code = null {
        get => $this->um_membershplan_module_code;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_module_code', $value);
            $this->um_membershplan_module_code = $value;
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
    public string|null $um_membershplan_description = null {
        get => $this->um_membershplan_description;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_description', $value);
            $this->um_membershplan_description = $value;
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
    public int|null $um_membershplan_order = 0 {
        get => $this->um_membershplan_order;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_order', $value);
            $this->um_membershplan_order = $value;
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
    public int|null $um_membershplan_inactive = 0 {
        get => $this->um_membershplan_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_inactive', $value);
            $this->um_membershplan_inactive = $value;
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
    public string|null $um_membershplan_optimistic_lock = 'now()' {
        get => $this->um_membershplan_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_optimistic_lock', $value);
            $this->um_membershplan_optimistic_lock = $value;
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
    public string|null $um_membershplan_inserted_timestamp = null {
        get => $this->um_membershplan_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_inserted_timestamp', $value);
            $this->um_membershplan_inserted_timestamp = $value;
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
    public int|null $um_membershplan_inserted_user_id = null {
        get => $this->um_membershplan_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_inserted_user_id', $value);
            $this->um_membershplan_inserted_user_id = $value;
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
    public string|null $um_membershplan_updated_timestamp = null {
        get => $this->um_membershplan_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_updated_timestamp', $value);
            $this->um_membershplan_updated_timestamp = $value;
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
    public int|null $um_membershplan_updated_user_id = null {
        get => $this->um_membershplan_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplan_updated_user_id', $value);
            $this->um_membershplan_updated_user_id = $value;
        }
    }
}
