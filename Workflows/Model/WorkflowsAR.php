<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Workflows\Model;

use Object\ActiveRecord;

class WorkflowsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Workflows::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['w9_workflow_tenant_id','w9_workflow_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $w9_workflow_tenant_id = null {
        get => $this->w9_workflow_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('w9_workflow_tenant_id', $value);
            $this->w9_workflow_tenant_id = $value;
        }
    }

    /**
     * Template #
     *
     *
     *
     * {domain{workflow_id_sequence}}
     *
     * @var int|null Domain: workflow_id_sequence Type: serial
     */
    public int|null $w9_workflow_id = null {
        get => $this->w9_workflow_id;
        set {
            $this->setFullPkAndFilledColumn('w9_workflow_id', $value);
            $this->w9_workflow_id = $value;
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
    public string|null $w9_workflow_code = null {
        get => $this->w9_workflow_code;
        set {
            $this->setFullPkAndFilledColumn('w9_workflow_code', $value);
            $this->w9_workflow_code = $value;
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
    public string|null $w9_workflow_name = null {
        get => $this->w9_workflow_name;
        set {
            $this->setFullPkAndFilledColumn('w9_workflow_name', $value);
            $this->w9_workflow_name = $value;
        }
    }

    /**
     * Versioned
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $w9_workflow_versioned = 0 {
        get => $this->w9_workflow_versioned;
        set {
            $this->setFullPkAndFilledColumn('w9_workflow_versioned', $value);
            $this->w9_workflow_versioned = $value;
        }
    }

    /**
     * Version Template #
     *
     *
     *
     * {domain{template_id}}
     *
     * @var int|null Domain: template_id Type: integer
     */
    public int|null $w9_workflow_version_w9_workflow_id = null {
        get => $this->w9_workflow_version_w9_workflow_id;
        set {
            $this->setFullPkAndFilledColumn('w9_workflow_version_w9_workflow_id', $value);
            $this->w9_workflow_version_w9_workflow_id = $value;
        }
    }

    /**
     * Version Code
     *
     *
     *
     * {domain{version_code}}
     *
     * @var string|null Domain: version_code Type: varchar
     */
    public string|null $w9_workflow_version_code = null {
        get => $this->w9_workflow_version_code;
        set {
            $this->setFullPkAndFilledColumn('w9_workflow_version_code', $value);
            $this->w9_workflow_version_code = $value;
        }
    }

    /**
     * Version Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $w9_workflow_version_name = null {
        get => $this->w9_workflow_version_name;
        set {
            $this->setFullPkAndFilledColumn('w9_workflow_version_name', $value);
            $this->w9_workflow_version_name = $value;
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
    public int|null $w9_workflow_inactive = 0 {
        get => $this->w9_workflow_inactive;
        set {
            $this->setFullPkAndFilledColumn('w9_workflow_inactive', $value);
            $this->w9_workflow_inactive = $value;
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
    public string|null $w9_workflow_optimistic_lock = 'now()' {
        get => $this->w9_workflow_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('w9_workflow_optimistic_lock', $value);
            $this->w9_workflow_optimistic_lock = $value;
        }
    }
}
