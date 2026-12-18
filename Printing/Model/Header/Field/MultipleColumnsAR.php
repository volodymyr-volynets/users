<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Printing\Model\Header\Field;

use Object\ActiveRecord;

class MultipleColumnsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = MultipleColumns::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['p8_hdrfldmult_tenant_id','p8_hdrfldmult_header_id','p8_hdrfldmult_model_code','p8_hdrfldmult_column_name','p8_hdrfldmult_hdrrowtype_code','p8_hdrfldmult_multiple_model_code','p8_hdrfldmult_multiple_column_name'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $p8_hdrfldmult_tenant_id = null {
        get => $this->p8_hdrfldmult_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfldmult_tenant_id', $value);
            $this->p8_hdrfldmult_tenant_id = $value;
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
    public int|null $p8_hdrfldmult_header_id = null {
        get => $this->p8_hdrfldmult_header_id;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfldmult_header_id', $value);
            $this->p8_hdrfldmult_header_id = $value;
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
    public string|null $p8_hdrfldmult_model_code = null {
        get => $this->p8_hdrfldmult_model_code;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfldmult_model_code', $value);
            $this->p8_hdrfldmult_model_code = $value;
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
    public string|null $p8_hdrfldmult_column_name = null {
        get => $this->p8_hdrfldmult_column_name;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfldmult_column_name', $value);
            $this->p8_hdrfldmult_column_name = $value;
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
    public string|null $p8_hdrfldmult_hdrrowtype_code = null {
        get => $this->p8_hdrfldmult_hdrrowtype_code;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfldmult_hdrrowtype_code', $value);
            $this->p8_hdrfldmult_hdrrowtype_code = $value;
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
    public int|null $p8_hdrfldmult_multiple_order = 0 {
        get => $this->p8_hdrfldmult_multiple_order;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfldmult_multiple_order', $value);
            $this->p8_hdrfldmult_multiple_order = $value;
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
    public string|null $p8_hdrfldmult_multiple_model_code = null {
        get => $this->p8_hdrfldmult_multiple_model_code;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfldmult_multiple_model_code', $value);
            $this->p8_hdrfldmult_multiple_model_code = $value;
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
    public string|null $p8_hdrfldmult_multiple_column_name = null {
        get => $this->p8_hdrfldmult_multiple_column_name;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfldmult_multiple_column_name', $value);
            $this->p8_hdrfldmult_multiple_column_name = $value;
        }
    }

    /**
     * Separator
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $p8_hdrfldmult_multiple_separator = null {
        get => $this->p8_hdrfldmult_multiple_separator;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfldmult_multiple_separator', $value);
            $this->p8_hdrfldmult_multiple_separator = $value;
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
    public int|null $p8_hdrfldmult_inactive = 0 {
        get => $this->p8_hdrfldmult_inactive;
        set {
            $this->setFullPkAndFilledColumn('p8_hdrfldmult_inactive', $value);
            $this->p8_hdrfldmult_inactive = $value;
        }
    }
}
