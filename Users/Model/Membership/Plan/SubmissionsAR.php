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

class SubmissionsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Submissions::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['um_membershplsubm_tenant_id','um_membershplsubm_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_membershplsubm_tenant_id = null {
        get => $this->um_membershplsubm_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_tenant_id', $value);
            $this->um_membershplsubm_tenant_id = $value;
        }
    }

    /**
     * Submission
     *
     *
     *
     * {domain{submission_id_sequence}}
     *
     * @var int|null Domain: submission_id_sequence Type: bigserial
     */
    public int|null $um_membershplsubm_id = null {
        get => $this->um_membershplsubm_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_id', $value);
            $this->um_membershplsubm_id = $value;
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
    public int|null $um_membershplsubm_um_user_id = null {
        get => $this->um_membershplsubm_um_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_um_user_id', $value);
            $this->um_membershplsubm_um_user_id = $value;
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
    public string|null $um_membershplsubm_um_membershplan_code = null {
        get => $this->um_membershplsubm_um_membershplan_code;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_um_membershplan_code', $value);
            $this->um_membershplsubm_um_membershplan_code = $value;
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
    public string|null $um_membershplsubm_um_memberspgroup_code = null {
        get => $this->um_membershplsubm_um_memberspgroup_code;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_um_memberspgroup_code', $value);
            $this->um_membershplsubm_um_memberspgroup_code = $value;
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
    public int|null $um_membershplsubm_um_membershplprice_id = null {
        get => $this->um_membershplsubm_um_membershplprice_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_um_membershplprice_id', $value);
            $this->um_membershplsubm_um_membershplprice_id = $value;
        }
    }

    /**
     * Period Type
     *
     *
     * {options_model{\Numbers\Users\Users\Model\Membership\Plan\Price\PricePeriodTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $um_membershplsubm_um_memshplprpertype_code = null {
        get => $this->um_membershplsubm_um_memshplprpertype_code;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_um_memshplprpertype_code', $value);
            $this->um_membershplsubm_um_memshplprpertype_code = $value;
        }
    }

    /**
     * Model Type
     *
     *
     * {options_model{\Numbers\Users\Users\Model\Membership\Plan\Price\PriceModelTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $um_membershplsubm_um_memshplprmdltype_code = null {
        get => $this->um_membershplsubm_um_memshplprmdltype_code;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_um_memshplprmdltype_code', $value);
            $this->um_membershplsubm_um_memshplprmdltype_code = $value;
        }
    }

    /**
     * Currency Code
     *
     *
     *
     * {domain{currency_code}}
     *
     * @var string|null Domain: currency_code Type: char
     */
    public string|null $um_membershplsubm_cy_currency_code = null {
        get => $this->um_membershplsubm_cy_currency_code;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_cy_currency_code', $value);
            $this->um_membershplsubm_cy_currency_code = $value;
        }
    }

    /**
     * Plan Amount
     *
     *
     *
     * {domain{amount}}
     *
     * @var mixed Domain: amount Type: bcnumeric
     */
    public mixed $um_membershplsubm_plan_amount = '0.00' {
        get => $this->um_membershplsubm_plan_amount;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_plan_amount', $value);
            $this->um_membershplsubm_plan_amount = $value;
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
    public int|null $um_membershplsubm_order = 0 {
        get => $this->um_membershplsubm_order;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_order', $value);
            $this->um_membershplsubm_order = $value;
        }
    }

    /**
     * Discount Amount
     *
     *
     *
     * {domain{amount}}
     *
     * @var mixed Domain: amount Type: bcnumeric
     */
    public mixed $um_membershplsubm_discount_amount = 0 {
        get => $this->um_membershplsubm_discount_amount;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_discount_amount', $value);
            $this->um_membershplsubm_discount_amount = $value;
        }
    }

    /**
     * Discount Type
     *
     *
     * {options_model{\Numbers\Users\Users\Model\Membership\Plan\Price\PriceDiscountTypes}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $um_membershplsubm_um_memshplprdistype_code = 'NONE' {
        get => $this->um_membershplsubm_um_memshplprdistype_code;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_um_memshplprdistype_code', $value);
            $this->um_membershplsubm_um_memshplprdistype_code = $value;
        }
    }

    /**
     * Discount Duration
     *
     *
     *
     * {domain{duration}}
     *
     * @var int|null Domain: duration Type: bigint
     */
    public int|null $um_membershplsubm_discount_duration = 0 {
        get => $this->um_membershplsubm_discount_duration;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_discount_duration', $value);
            $this->um_membershplsubm_discount_duration = $value;
        }
    }

    /**
     * Discount Description
     *
     *
     *
     * {domain{description}}
     *
     * @var string|null Domain: description Type: varchar
     */
    public string|null $um_membershplsubm_discount_description = null {
        get => $this->um_membershplsubm_discount_description;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_discount_description', $value);
            $this->um_membershplsubm_discount_description = $value;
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
    public string|null $um_membershplsubm_effective_from = null {
        get => $this->um_membershplsubm_effective_from;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_effective_from', $value);
            $this->um_membershplsubm_effective_from = $value;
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
    public string|null $um_membershplsubm_effective_to = null {
        get => $this->um_membershplsubm_effective_to;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_effective_to', $value);
            $this->um_membershplsubm_effective_to = $value;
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
    public int|null $um_membershplsubm_inactive = 0 {
        get => $this->um_membershplsubm_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_inactive', $value);
            $this->um_membershplsubm_inactive = $value;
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
    public string|null $um_membershplsubm_inserted_timestamp = null {
        get => $this->um_membershplsubm_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_inserted_timestamp', $value);
            $this->um_membershplsubm_inserted_timestamp = $value;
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
    public int|null $um_membershplsubm_inserted_user_id = null {
        get => $this->um_membershplsubm_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_inserted_user_id', $value);
            $this->um_membershplsubm_inserted_user_id = $value;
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
    public string|null $um_membershplsubm_updated_timestamp = null {
        get => $this->um_membershplsubm_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_updated_timestamp', $value);
            $this->um_membershplsubm_updated_timestamp = $value;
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
    public int|null $um_membershplsubm_updated_user_id = null {
        get => $this->um_membershplsubm_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_membershplsubm_updated_user_id', $value);
            $this->um_membershplsubm_updated_user_id = $value;
        }
    }
}
