<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Workflows\Model\Workflow;

use Object\ActiveRecord;

class StepsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Steps::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['w9_wrkflstep_tenant_id','w9_wrkflstep_workflow_id','w9_wrkflstep_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $w9_wrkflstep_tenant_id = null {
        get => $this->w9_wrkflstep_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('w9_wrkflstep_tenant_id', $value);
            $this->w9_wrkflstep_tenant_id = $value;
        }
    }

    /**
     * Workflow #
     *
     *
     *
     * {domain{workflow_id}}
     *
     * @var int|null Domain: workflow_id Type: integer
     */
    public int|null $w9_wrkflstep_workflow_id = null {
        get => $this->w9_wrkflstep_workflow_id;
        set {
            $this->setFullPkAndFilledColumn('w9_wrkflstep_workflow_id', $value);
            $this->w9_wrkflstep_workflow_id = $value;
        }
    }

    /**
     * Step #
     *
     *
     *
     * {domain{step_id}}
     *
     * @var int|null Domain: step_id Type: integer
     */
    public int|null $w9_wrkflstep_id = null {
        get => $this->w9_wrkflstep_id;
        set {
            $this->setFullPkAndFilledColumn('w9_wrkflstep_id', $value);
            $this->w9_wrkflstep_id = $value;
        }
    }

    /**
     * Type
     *
     *
     * {options_model{\Numbers\Users\Workflows\Model\Workflow\Step\Types}}
     * {domain{type_id}}
     *
     * @var int|null Domain: type_id Type: smallint
     */
    public int|null $w9_wrkflstep_wrkflstptype_id = null {
        get => $this->w9_wrkflstep_wrkflstptype_id;
        set {
            $this->setFullPkAndFilledColumn('w9_wrkflstep_wrkflstptype_id', $value);
            $this->w9_wrkflstep_wrkflstptype_id = $value;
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
    public string|null $w9_wrkflstep_name = null {
        get => $this->w9_wrkflstep_name;
        set {
            $this->setFullPkAndFilledColumn('w9_wrkflstep_name', $value);
            $this->w9_wrkflstep_name = $value;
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
    public int|null $w9_wrkflstep_order = 0 {
        get => $this->w9_wrkflstep_order;
        set {
            $this->setFullPkAndFilledColumn('w9_wrkflstep_order', $value);
            $this->w9_wrkflstep_order = $value;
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
    public int|null $w9_wrkflstep_inactive = 0 {
        get => $this->w9_wrkflstep_inactive;
        set {
            $this->setFullPkAndFilledColumn('w9_wrkflstep_inactive', $value);
            $this->w9_wrkflstep_inactive = $value;
        }
    }
}
