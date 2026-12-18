<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Printing\Model\Template;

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
    public array $object_table_pk = ['p8_templtype_tenant_id','p8_templtype_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $p8_templtype_tenant_id = null {
        get => $this->p8_templtype_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('p8_templtype_tenant_id', $value);
            $this->p8_templtype_tenant_id = $value;
        }
    }

    /**
     * Type #
     *
     *
     *
     * {domain{type_id}}
     *
     * @var int|null Domain: type_id Type: smallint
     */
    public int|null $p8_templtype_id = null {
        get => $this->p8_templtype_id;
        set {
            $this->setFullPkAndFilledColumn('p8_templtype_id', $value);
            $this->p8_templtype_id = $value;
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
    public string|null $p8_templtype_name = null {
        get => $this->p8_templtype_name;
        set {
            $this->setFullPkAndFilledColumn('p8_templtype_name', $value);
            $this->p8_templtype_name = $value;
        }
    }

    /**
     * Collection Model
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $p8_templtype_collection_model = null {
        get => $this->p8_templtype_collection_model;
        set {
            $this->setFullPkAndFilledColumn('p8_templtype_collection_model', $value);
            $this->p8_templtype_collection_model = $value;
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
    public int|null $p8_templtype_inactive = 0 {
        get => $this->p8_templtype_inactive;
        set {
            $this->setFullPkAndFilledColumn('p8_templtype_inactive', $value);
            $this->p8_templtype_inactive = $value;
        }
    }
}
