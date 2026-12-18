<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\Classification\Model;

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
    public array $object_table_pk = ['um_clsmpr_tenant_id','um_clsmpr_um_classification_id','um_clsmpr_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_clsmpr_tenant_id = null {
        get => $this->um_clsmpr_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_clsmpr_tenant_id', $value);
            $this->um_clsmpr_tenant_id = $value;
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
    public string|null $um_clsmpr_timestamp = 'now()' {
        get => $this->um_clsmpr_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_clsmpr_timestamp', $value);
            $this->um_clsmpr_timestamp = $value;
        }
    }

    /**
     * Classification #
     *
     *
     *
     * {domain{classification_id}}
     *
     * @var int|null Domain: classification_id Type: integer
     */
    public int|null $um_clsmpr_um_classification_id = null {
        get => $this->um_clsmpr_um_classification_id;
        set {
            $this->setFullPkAndFilledColumn('um_clsmpr_um_classification_id', $value);
            $this->um_clsmpr_um_classification_id = $value;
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
    public int|null $um_clsmpr_id = null {
        get => $this->um_clsmpr_id;
        set {
            $this->setFullPkAndFilledColumn('um_clsmpr_id', $value);
            $this->um_clsmpr_id = $value;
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
    public string|null $um_clsmpr_prefixes = null {
        get => $this->um_clsmpr_prefixes;
        set {
            $this->setFullPkAndFilledColumn('um_clsmpr_prefixes', $value);
            $this->um_clsmpr_prefixes = $value;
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
    public int|null $um_clsmpr_inactive = 0 {
        get => $this->um_clsmpr_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_clsmpr_inactive', $value);
            $this->um_clsmpr_inactive = $value;
        }
    }
}
