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

class TemplatesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Templates::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['p8_template_tenant_id','p8_template_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $p8_template_tenant_id = null {
        get => $this->p8_template_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('p8_template_tenant_id', $value);
            $this->p8_template_tenant_id = $value;
        }
    }

    /**
     * Template #
     *
     *
     *
     * {domain{template_id_sequence}}
     *
     * @var int|null Domain: template_id_sequence Type: serial
     */
    public int|null $p8_template_id = null {
        get => $this->p8_template_id;
        set {
            $this->setFullPkAndFilledColumn('p8_template_id', $value);
            $this->p8_template_id = $value;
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
    public string|null $p8_template_code = null {
        get => $this->p8_template_code;
        set {
            $this->setFullPkAndFilledColumn('p8_template_code', $value);
            $this->p8_template_code = $value;
        }
    }

    /**
     * Type
     *
     *
     *
     * {domain{type_id}}
     *
     * @var int|null Domain: type_id Type: smallint
     */
    public int|null $p8_template_templtype_id = null {
        get => $this->p8_template_templtype_id;
        set {
            $this->setFullPkAndFilledColumn('p8_template_templtype_id', $value);
            $this->p8_template_templtype_id = $value;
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
    public string|null $p8_template_name = null {
        get => $this->p8_template_name;
        set {
            $this->setFullPkAndFilledColumn('p8_template_name', $value);
            $this->p8_template_name = $value;
        }
    }

    /**
     * Orientation
     *
     *
     *
     * {domain{print_orientation}}
     *
     * @var string|null Domain: print_orientation Type: varchar
     */
    public string|null $p8_template_print_orientation = null {
        get => $this->p8_template_print_orientation;
        set {
            $this->setFullPkAndFilledColumn('p8_template_print_orientation', $value);
            $this->p8_template_print_orientation = $value;
        }
    }

    /**
     * Format
     *
     *
     *
     * {domain{print_format}}
     *
     * @var string|null Domain: print_format Type: varchar
     */
    public string|null $p8_template_print_format = null {
        get => $this->p8_template_print_format;
        set {
            $this->setFullPkAndFilledColumn('p8_template_print_format', $value);
            $this->p8_template_print_format = $value;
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
    public string|null $p8_template_font_family = null {
        get => $this->p8_template_font_family;
        set {
            $this->setFullPkAndFilledColumn('p8_template_font_family', $value);
            $this->p8_template_font_family = $value;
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
    public int|null $p8_template_font_size = 8 {
        get => $this->p8_template_font_size;
        set {
            $this->setFullPkAndFilledColumn('p8_template_font_size', $value);
            $this->p8_template_font_size = $value;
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
    public int|null $p8_template_versioned = 0 {
        get => $this->p8_template_versioned;
        set {
            $this->setFullPkAndFilledColumn('p8_template_versioned', $value);
            $this->p8_template_versioned = $value;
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
    public int|null $p8_template_version_p8_template_id = null {
        get => $this->p8_template_version_p8_template_id;
        set {
            $this->setFullPkAndFilledColumn('p8_template_version_p8_template_id', $value);
            $this->p8_template_version_p8_template_id = $value;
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
    public string|null $p8_template_version_code = null {
        get => $this->p8_template_version_code;
        set {
            $this->setFullPkAndFilledColumn('p8_template_version_code', $value);
            $this->p8_template_version_code = $value;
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
    public string|null $p8_template_version_name = null {
        get => $this->p8_template_version_name;
        set {
            $this->setFullPkAndFilledColumn('p8_template_version_name', $value);
            $this->p8_template_version_name = $value;
        }
    }

    /**
     * Version Headers
     *
     *
     *
     *
     *
     * @var mixed Type: json
     */
    public mixed $p8_template_version_headers = null {
        get => $this->p8_template_version_headers;
        set {
            $this->setFullPkAndFilledColumn('p8_template_version_headers', $value);
            $this->p8_template_version_headers = $value;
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
    public int|null $p8_template_inactive = 0 {
        get => $this->p8_template_inactive;
        set {
            $this->setFullPkAndFilledColumn('p8_template_inactive', $value);
            $this->p8_template_inactive = $value;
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
    public string|null $p8_template_optimistic_lock = 'now()' {
        get => $this->p8_template_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('p8_template_optimistic_lock', $value);
            $this->p8_template_optimistic_lock = $value;
        }
    }
}
