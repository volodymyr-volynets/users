<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Team\Model;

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
    public array $object_table_pk = ['um_temmpr_tenant_id','um_temmpr_team_id','um_temmpr_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_temmpr_tenant_id = null {
        get => $this->um_temmpr_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_temmpr_tenant_id', $value);
            $this->um_temmpr_tenant_id = $value;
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
    public string|null $um_temmpr_timestamp = 'now()' {
        get => $this->um_temmpr_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_temmpr_timestamp', $value);
            $this->um_temmpr_timestamp = $value;
        }
    }

    /**
     * Team #
     *
     *
     *
     * {domain{team_id}}
     *
     * @var int|null Domain: team_id Type: integer
     */
    public int|null $um_temmpr_team_id = null {
        get => $this->um_temmpr_team_id;
        set {
            $this->setFullPkAndFilledColumn('um_temmpr_team_id', $value);
            $this->um_temmpr_team_id = $value;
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
    public int|null $um_temmpr_id = null {
        get => $this->um_temmpr_id;
        set {
            $this->setFullPkAndFilledColumn('um_temmpr_id', $value);
            $this->um_temmpr_id = $value;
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
    public string|null $um_temmpr_prefixes = null {
        get => $this->um_temmpr_prefixes;
        set {
            $this->setFullPkAndFilledColumn('um_temmpr_prefixes', $value);
            $this->um_temmpr_prefixes = $value;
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
    public int|null $um_temmpr_inactive = 0 {
        get => $this->um_temmpr_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_temmpr_inactive', $value);
            $this->um_temmpr_inactive = $value;
        }
    }
}
