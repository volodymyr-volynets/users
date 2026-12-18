<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Printing\Model;

use Object\ActiveRecord;

class HeadersAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Headers::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['p8_header_tenant_id','p8_header_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $p8_header_tenant_id = null {
        get => $this->p8_header_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('p8_header_tenant_id', $value);
            $this->p8_header_tenant_id = $value;
        }
    }

    /**
     * Header #
     *
     *
     *
     * {domain{header_id_sequence}}
     *
     * @var int|null Domain: header_id_sequence Type: serial
     */
    public int|null $p8_header_id = null {
        get => $this->p8_header_id;
        set {
            $this->setFullPkAndFilledColumn('p8_header_id', $value);
            $this->p8_header_id = $value;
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
    public string|null $p8_header_code = null {
        get => $this->p8_header_code;
        set {
            $this->setFullPkAndFilledColumn('p8_header_code', $value);
            $this->p8_header_code = $value;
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
    public string|null $p8_header_name = null {
        get => $this->p8_header_name;
        set {
            $this->setFullPkAndFilledColumn('p8_header_name', $value);
            $this->p8_header_name = $value;
        }
    }

    /**
     * Template #
     *
     *
     *
     * {domain{template_id}}
     *
     * @var int|null Domain: template_id Type: integer
     */
    public int|null $p8_header_template_id = null {
        get => $this->p8_header_template_id;
        set {
            $this->setFullPkAndFilledColumn('p8_header_template_id', $value);
            $this->p8_header_template_id = $value;
        }
    }

    /**
     * Data Model Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $p8_header_data_model_code = null {
        get => $this->p8_header_data_model_code;
        set {
            $this->setFullPkAndFilledColumn('p8_header_data_model_code', $value);
            $this->p8_header_data_model_code = $value;
        }
    }

    /**
     * Skip Rendering
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $p8_header_skip_rendering = 0 {
        get => $this->p8_header_skip_rendering;
        set {
            $this->setFullPkAndFilledColumn('p8_header_skip_rendering', $value);
            $this->p8_header_skip_rendering = $value;
        }
    }

    /**
     * Start At Rows
     *
     *
     *
     * {domain{order}}
     *
     * @var int|null Domain: order Type: integer
     */
    public int|null $p8_header_start_at_rows = 0 {
        get => $this->p8_header_start_at_rows;
        set {
            $this->setFullPkAndFilledColumn('p8_header_start_at_rows', $value);
            $this->p8_header_start_at_rows = $value;
        }
    }

    /**
     * Start At Page
     *
     *
     *
     * {domain{order}}
     *
     * @var int|null Domain: order Type: integer
     */
    public int|null $p8_header_start_at_page = 0 {
        get => $this->p8_header_start_at_page;
        set {
            $this->setFullPkAndFilledColumn('p8_header_start_at_page', $value);
            $this->p8_header_start_at_page = $value;
        }
    }

    /**
     * Switch To Max
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $p8_header_switch_to_max = 0 {
        get => $this->p8_header_switch_to_max;
        set {
            $this->setFullPkAndFilledColumn('p8_header_switch_to_max', $value);
            $this->p8_header_switch_to_max = $value;
        }
    }

    /**
     * Font Family
     *
     *
     *
     * {domain{font_family}}
     *
     * @var string|null Domain: font_family Type: varchar
     */
    public string|null $p8_header_font_family = null {
        get => $this->p8_header_font_family;
        set {
            $this->setFullPkAndFilledColumn('p8_header_font_family', $value);
            $this->p8_header_font_family = $value;
        }
    }

    /**
     * Font Style
     *
     *
     *
     * {domain{font_style}}
     *
     * @var string|null Domain: font_style Type: varchar
     */
    public string|null $p8_header_font_style = null {
        get => $this->p8_header_font_style;
        set {
            $this->setFullPkAndFilledColumn('p8_header_font_style', $value);
            $this->p8_header_font_style = $value;
        }
    }

    /**
     * Font Size
     *
     *
     *
     * {domain{font_size}}
     *
     * @var int|null Domain: font_size Type: integer
     */
    public int|null $p8_header_font_size = 8 {
        get => $this->p8_header_font_size;
        set {
            $this->setFullPkAndFilledColumn('p8_header_font_size', $value);
            $this->p8_header_font_size = $value;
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
    public int|null $p8_header_inactive = 0 {
        get => $this->p8_header_inactive;
        set {
            $this->setFullPkAndFilledColumn('p8_header_inactive', $value);
            $this->p8_header_inactive = $value;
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
    public string|null $p8_header_optimistic_lock = 'now()' {
        get => $this->p8_header_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('p8_header_optimistic_lock', $value);
            $this->p8_header_optimistic_lock = $value;
        }
    }
}
