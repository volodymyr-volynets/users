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

class ModuleIDsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = ModuleIDs::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['um_clsmdl_tenant_id','um_clsmdl_um_classification_id','um_clsmdl_module_code','um_clsmdl_module_id','um_clsmdl_model_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $um_clsmdl_tenant_id = null {
        get => $this->um_clsmdl_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('um_clsmdl_tenant_id', $value);
            $this->um_clsmdl_tenant_id = $value;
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
    public string|null $um_clsmdl_timestamp = 'now()' {
        get => $this->um_clsmdl_timestamp;
        set {
            $this->setFullPkAndFilledColumn('um_clsmdl_timestamp', $value);
            $this->um_clsmdl_timestamp = $value;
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
    public int|null $um_clsmdl_um_classification_id = null {
        get => $this->um_clsmdl_um_classification_id;
        set {
            $this->setFullPkAndFilledColumn('um_clsmdl_um_classification_id', $value);
            $this->um_clsmdl_um_classification_id = $value;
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
    public string|null $um_clsmdl_module_code = null {
        get => $this->um_clsmdl_module_code;
        set {
            $this->setFullPkAndFilledColumn('um_clsmdl_module_code', $value);
            $this->um_clsmdl_module_code = $value;
        }
    }

    /**
     * Module #
     *
     *
     *
     * {domain{module_id}}
     *
     * @var int|null Domain: module_id Type: integer
     */
    public int|null $um_clsmdl_module_id = null {
        get => $this->um_clsmdl_module_id;
        set {
            $this->setFullPkAndFilledColumn('um_clsmdl_module_id', $value);
            $this->um_clsmdl_module_id = $value;
        }
    }

    /**
     * Model #
     *
     *
     *
     * {domain{model_id}}
     *
     * @var int|null Domain: model_id Type: integer
     */
    public int|null $um_clsmdl_model_id = null {
        get => $this->um_clsmdl_model_id;
        set {
            $this->setFullPkAndFilledColumn('um_clsmdl_model_id', $value);
            $this->um_clsmdl_model_id = $value;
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
    public int|null $um_clsmdl_inactive = 0 {
        get => $this->um_clsmdl_inactive;
        set {
            $this->setFullPkAndFilledColumn('um_clsmdl_inactive', $value);
            $this->um_clsmdl_inactive = $value;
        }
    }
}
