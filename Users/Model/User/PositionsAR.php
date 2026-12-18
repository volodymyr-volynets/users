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

class PositionsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Positions::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['um_usrpos_tenant_id','um_usrpos_user_id','um_usrpos_um_position_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_usrpos_tenant_id = null {
        get => $this->um_usrpos_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_tenant_id', $value);
            $this->um_usrpos_tenant_id = $value;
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
    public int|null $um_usrpos_user_id = null {
        get => $this->um_usrpos_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_user_id', $value);
            $this->um_usrpos_user_id = $value;
        }
    }

    /**
     * SBU #
     *
     *
     *
     * {domain{sbu_id}}
     *
     * @var int|null Domain: sbu_id Type: integer
     */
    public int|null $um_usrpos_on_sbu_id = null {
        get => $this->um_usrpos_on_sbu_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_on_sbu_id', $value);
            $this->um_usrpos_on_sbu_id = $value;
        }
    }

    /**
     * Department #
     *
     *
     *
     * {domain{department_id}}
     *
     * @var int|null Domain: department_id Type: integer
     */
    public int|null $um_usrpos_on_department_id = null {
        get => $this->um_usrpos_on_department_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_on_department_id', $value);
            $this->um_usrpos_on_department_id = $value;
        }
    }

    /**
     * Position #
     *
     *
     *
     * {domain{position_id}}
     *
     * @var int|null Domain: position_id Type: integer
     */
    public int|null $um_usrpos_um_position_id = null {
        get => $this->um_usrpos_um_position_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_um_position_id', $value);
            $this->um_usrpos_um_position_id = $value;
        }
    }

    /**
     * Primary
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $um_usrpos_primary = 0 {
        get => $this->um_usrpos_primary;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_primary', $value);
            $this->um_usrpos_primary = $value;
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
    public string|null $um_usrpos_effective_from = null {
        get => $this->um_usrpos_effective_from;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_effective_from', $value);
            $this->um_usrpos_effective_from = $value;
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
    public string|null $um_usrpos_effective_to = null {
        get => $this->um_usrpos_effective_to;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_effective_to', $value);
            $this->um_usrpos_effective_to = $value;
        }
    }

    /**
     * Employment Type
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $um_usrpos_um_positemptype_code = null {
        get => $this->um_usrpos_um_positemptype_code;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_um_positemptype_code', $value);
            $this->um_usrpos_um_positemptype_code = $value;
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
    public int|null $um_usrpos_inactive = 0 {
        get => $this->um_usrpos_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_inactive', $value);
            $this->um_usrpos_inactive = $value;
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
    public string|null $um_usrpos_inserted_timestamp = null {
        get => $this->um_usrpos_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_inserted_timestamp', $value);
            $this->um_usrpos_inserted_timestamp = $value;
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
    public int|null $um_usrpos_inserted_user_id = null {
        get => $this->um_usrpos_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_inserted_user_id', $value);
            $this->um_usrpos_inserted_user_id = $value;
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
    public string|null $um_usrpos_updated_timestamp = null {
        get => $this->um_usrpos_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_updated_timestamp', $value);
            $this->um_usrpos_updated_timestamp = $value;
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
    public int|null $um_usrpos_updated_user_id = null {
        get => $this->um_usrpos_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('um_usrpos_updated_user_id', $value);
            $this->um_usrpos_updated_user_id = $value;
        }
    }
}
