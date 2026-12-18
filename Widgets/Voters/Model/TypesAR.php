<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Widgets\Voters\Model;

use Object\ActiveRecord;

class TypesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Types::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['um_vtrtype_tenant_id','um_vtrtype_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_vtrtype_tenant_id = null {
        get => $this->um_vtrtype_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_vtrtype_tenant_id', $value);
            $this->um_vtrtype_tenant_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{type_code}}
     *
     * @var string|null Domain: type_code Type: varchar
     */
    public string|null $um_vtrtype_code = null {
        get => $this->um_vtrtype_code;
        set {
            $this->setFullPkAndFilledColumn('um_vtrtype_code', $value);
            $this->um_vtrtype_code = $value;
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
    public string|null $um_vtrtype_name = null {
        get => $this->um_vtrtype_name;
        set {
            $this->setFullPkAndFilledColumn('um_vtrtype_name', $value);
            $this->um_vtrtype_name = $value;
        }
    }

    /**
     * Percent Pass
     *
     *
     *
     * {domain{percent}}
     *
     * @var int|null Domain: percent Type: integer
     */
    public int|null $um_vtrtype_pass_percent = 0 {
        get => $this->um_vtrtype_pass_percent;
        set {
            $this->setFullPkAndFilledColumn('um_vtrtype_pass_percent', $value);
            $this->um_vtrtype_pass_percent = $value;
        }
    }

    /**
     * Owner Type #
     *
     *
     *
     * {domain{type_id}}
     *
     * @var int|null Domain: type_id Type: smallint
     */
    public int|null $um_vtrtype_ownertype_id = null {
        get => $this->um_vtrtype_ownertype_id;
        set {
            $this->setFullPkAndFilledColumn('um_vtrtype_ownertype_id', $value);
            $this->um_vtrtype_ownertype_id = $value;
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
    public int|null $um_vtrtype_inactive = 0 {
        get => $this->um_vtrtype_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_vtrtype_inactive', $value);
            $this->um_vtrtype_inactive = $value;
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
    public string|null $um_vtrtype_optimistic_lock = 'now()' {
        get => $this->um_vtrtype_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('um_vtrtype_optimistic_lock', $value);
            $this->um_vtrtype_optimistic_lock = $value;
        }
    }
}
