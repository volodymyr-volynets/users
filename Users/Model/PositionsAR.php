<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model;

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
    public array $object_table_pk = ['um_position_tenant_id','um_position_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_position_tenant_id = null {
        get => $this->um_position_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_position_tenant_id', $value);
            $this->um_position_tenant_id = $value;
        }
    }

    /**
     * Position #
     *
     *
     *
     * {domain{position_id_sequence}}
     *
     * @var int|null Domain: position_id_sequence Type: serial
     */
    public int|null $um_position_id = null {
        get => $this->um_position_id;
        set {
            $this->setFullPkAndFilledColumn('um_position_id', $value);
            $this->um_position_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $um_position_code = null {
        get => $this->um_position_code;
        set {
            $this->setFullPkAndFilledColumn('um_position_code', $value);
            $this->um_position_code = $value;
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
    public int|null $um_position_on_sbu_id = null {
        get => $this->um_position_on_sbu_id;
        set {
            $this->setFullPkAndFilledColumn('um_position_on_sbu_id', $value);
            $this->um_position_on_sbu_id = $value;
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
    public int|null $um_position_on_department_id = null {
        get => $this->um_position_on_department_id;
        set {
            $this->setFullPkAndFilledColumn('um_position_on_department_id', $value);
            $this->um_position_on_department_id = $value;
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
    public string|null $um_position_name = null {
        get => $this->um_position_name;
        set {
            $this->setFullPkAndFilledColumn('um_position_name', $value);
            $this->um_position_name = $value;
        }
    }

    /**
     * Weight
     *
     *
     *
     * {domain{weight}}
     *
     * @var int|null Domain: weight Type: integer
     */
    public int|null $um_position_weight = null {
        get => $this->um_position_weight;
        set {
            $this->setFullPkAndFilledColumn('um_position_weight', $value);
            $this->um_position_weight = $value;
        }
    }

    /**
     * Clearance Level #
     *
     *
     *
     * {domain{clearance_level_id}}
     *
     * @var int|null Domain: clearance_level_id Type: smallint
     */
    public int|null $um_position_sm_secclearlevel_id = null {
        get => $this->um_position_sm_secclearlevel_id;
        set {
            $this->setFullPkAndFilledColumn('um_position_sm_secclearlevel_id', $value);
            $this->um_position_sm_secclearlevel_id = $value;
        }
    }

    /**
     * Level Code
     *
     *
     * {options_model{\Numbers\Users\Users\Model\Position\PositionLevels}}
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $um_position_um_positlevel_code = null {
        get => $this->um_position_um_positlevel_code;
        set {
            $this->setFullPkAndFilledColumn('um_position_um_positlevel_code', $value);
            $this->um_position_um_positlevel_code = $value;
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
    public int|null $um_position_inactive = 0 {
        get => $this->um_position_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_position_inactive', $value);
            $this->um_position_inactive = $value;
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
    public string|null $um_position_optimistic_lock = 'now()' {
        get => $this->um_position_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('um_position_optimistic_lock', $value);
            $this->um_position_optimistic_lock = $value;
        }
    }
}
