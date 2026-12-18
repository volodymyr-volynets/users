<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Domain\Model;

use Object\ActiveRecord;

class PrefixesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Prefixes::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['um_dommpr_tenant_id','um_dommpr_um_domain_id','um_dommpr_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_dommpr_tenant_id = null {
        get => $this->um_dommpr_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_dommpr_tenant_id', $value);
            $this->um_dommpr_tenant_id = $value;
        }
    }

    /**
     * Timestamp
     *
     *
     *
     * {domain{timestamp_now}}
     *
     * @var string|null Domain: timestamp_now Type: timestamp
     */
    public string|null $um_dommpr_timestamp = 'now()' {
        get => $this->um_dommpr_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_dommpr_timestamp', $value);
            $this->um_dommpr_timestamp = $value;
        }
    }

    /**
     * Domain #
     *
     *
     *
     * {domain{domain_id}}
     *
     * @var int|null Domain: domain_id Type: integer
     */
    public int|null $um_dommpr_um_domain_id = null {
        get => $this->um_dommpr_um_domain_id;
        set {
            $this->setFullPkAndFilledColumn('um_dommpr_um_domain_id', $value);
            $this->um_dommpr_um_domain_id = $value;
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
    public int|null $um_dommpr_id = null {
        get => $this->um_dommpr_id;
        set {
            $this->setFullPkAndFilledColumn('um_dommpr_id', $value);
            $this->um_dommpr_id = $value;
        }
    }

    /**
     * Prefixes
     *
     *
     *
     * {domain{prefixes}}
     *
     * @var string|null Domain: prefixes Type: text
     */
    public string|null $um_dommpr_prefixes = null {
        get => $this->um_dommpr_prefixes;
        set {
            $this->setFullPkAndFilledColumn('um_dommpr_prefixes', $value);
            $this->um_dommpr_prefixes = $value;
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
    public int|null $um_dommpr_inactive = 0 {
        get => $this->um_dommpr_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_dommpr_inactive', $value);
            $this->um_dommpr_inactive = $value;
        }
    }
}
