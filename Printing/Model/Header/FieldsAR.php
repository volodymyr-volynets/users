<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Printing\Model\Header;

use Object\ActiveRecord;

class FieldsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Fields::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['p8_hdrfield_tenant_id','p8_hdrfield_header_id','p8_hdrfield_model_code','p8_hdrfield_column_name','p8_hdrfield_hdrrowtype_code'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $p8_hdrfield_tenant_id = null {
        get => $this->p8_hdrfield_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_tenant_id', $value);
            $this->p8_hdrfield_tenant_id = $value;
        }
    }

    /**
     * Header #
     *
     *
     *
     * {domain{header_id}}
     *
     * @var int|null Domain: header_id Type: integer
     */
    public int|null $p8_hdrfield_header_id = null {
        get => $this->p8_hdrfield_header_id;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_header_id', $value);
            $this->p8_hdrfield_header_id = $value;
        }
    }

    /**
     * Model Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $p8_hdrfield_model_code = null {
        get => $this->p8_hdrfield_model_code;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_model_code', $value);
            $this->p8_hdrfield_model_code = $value;
        }
    }

    /**
     * Column
     *
     *
     *
     * {domain{column_name}}
     *
     * @var string|null Domain: column_name Type: varchar
     */
    public string|null $p8_hdrfield_column_name = null {
        get => $this->p8_hdrfield_column_name;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_column_name', $value);
            $this->p8_hdrfield_column_name = $value;
        }
    }

    /**
     * Row Type
     *
     *
     * {options_model{\Numbers\Users\Printing\Model\Header\RowTypes}}
     * {domain{type_code}}
     *
     * @var string|null Domain: type_code Type: varchar
     */
    public string|null $p8_hdrfield_hdrrowtype_code = null {
        get => $this->p8_hdrfield_hdrrowtype_code;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_hdrrowtype_code', $value);
            $this->p8_hdrfield_hdrrowtype_code = $value;
        }
    }

    /**
     * Label Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $p8_hdrfield_label_name = null {
        get => $this->p8_hdrfield_label_name;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_label_name', $value);
            $this->p8_hdrfield_label_name = $value;
        }
    }

    /**
     * Percent
     *
     *
     *
     * {domain{percent}}
     *
     * @var int|null Domain: percent Type: integer
     */
    public int|null $p8_hdrfield_percent = 0 {
        get => $this->p8_hdrfield_percent;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_percent', $value);
            $this->p8_hdrfield_percent = $value;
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
    public int|null $p8_hdrfield_order = 0 {
        get => $this->p8_hdrfield_order;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_order', $value);
            $this->p8_hdrfield_order = $value;
        }
    }

    /**
     * Other Options
     *
     *
     *
     *
     *
     * @var mixed Type: json
     */
    public mixed $p8_hdrfield_other_options = null {
        get => $this->p8_hdrfield_other_options;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_other_options', $value);
            $this->p8_hdrfield_other_options = $value;
        }
    }

    /**
     * Skip Empty
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $p8_hdrfield_skip_empty = 0 {
        get => $this->p8_hdrfield_skip_empty;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_skip_empty', $value);
            $this->p8_hdrfield_skip_empty = $value;
        }
    }

    /**
     * Value
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $p8_hdrfield_value = null {
        get => $this->p8_hdrfield_value;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_value', $value);
            $this->p8_hdrfield_value = $value;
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
    public int|null $p8_hdrfield_inactive = 0 {
        get => $this->p8_hdrfield_inactive;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfield_inactive', $value);
            $this->p8_hdrfield_inactive = $value;
        }
    }
}
