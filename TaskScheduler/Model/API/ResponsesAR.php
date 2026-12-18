<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\TaskScheduler\Model\API;

use Object\ActiveRecord;

class ResponsesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Responses::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ts_apiresp_tenant_id','ts_apiresp_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ts_apiresp_tenant_id = null {
        get => $this->ts_apiresp_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_tenant_id', $value);
            $this->ts_apiresp_tenant_id = $value;
        }
    }

    /**
     * Response #
     *
     *
     *
     * {domain{big_id_sequence}}
     *
     * @var int|null Domain: big_id_sequence Type: bigserial
     */
    public int|null $ts_apiresp_id = null {
        get => $this->ts_apiresp_id;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_id', $value);
            $this->ts_apiresp_id = $value;
        }
    }

    /**
     * Record # (1)
     *
     *
     *
     * {domain{big_id}}
     *
     * @var int|null Domain: big_id Type: bigint
     */
    public int|null $ts_apiresp_record_01_id = null {
        get => $this->ts_apiresp_record_01_id;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_record_01_id', $value);
            $this->ts_apiresp_record_01_id = $value;
        }
    }

    /**
     * Record # (2)
     *
     *
     *
     * {domain{big_id}}
     *
     * @var int|null Domain: big_id Type: bigint
     */
    public int|null $ts_apiresp_record_02_id = null {
        get => $this->ts_apiresp_record_02_id;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_record_02_id', $value);
            $this->ts_apiresp_record_02_id = $value;
        }
    }

    /**
     * Record # (3)
     *
     *
     *
     * {domain{big_id}}
     *
     * @var int|null Domain: big_id Type: bigint
     */
    public int|null $ts_apiresp_record_03_id = null {
        get => $this->ts_apiresp_record_03_id;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_record_03_id', $value);
            $this->ts_apiresp_record_03_id = $value;
        }
    }

    /**
     * Record Code (4)
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ts_apiresp_record_04_code = null {
        get => $this->ts_apiresp_record_04_code;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_record_04_code', $value);
            $this->ts_apiresp_record_04_code = $value;
        }
    }

    /**
     * Record Code (5)
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ts_apiresp_record_05_code = null {
        get => $this->ts_apiresp_record_05_code;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_record_05_code', $value);
            $this->ts_apiresp_record_05_code = $value;
        }
    }

    /**
     * Record Code (6)
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ts_apiresp_record_06_code = null {
        get => $this->ts_apiresp_record_06_code;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_record_06_code', $value);
            $this->ts_apiresp_record_06_code = $value;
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
    public string|null $ts_apiresp_module_code = null {
        get => $this->ts_apiresp_module_code;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_module_code', $value);
            $this->ts_apiresp_module_code = $value;
        }
    }

    /**
     * Type
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ts_apiresp_type = null {
        get => $this->ts_apiresp_type;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_type', $value);
            $this->ts_apiresp_type = $value;
        }
    }

    /**
     * Status
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ts_apiresp_status = null {
        get => $this->ts_apiresp_status;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_status', $value);
            $this->ts_apiresp_status = $value;
        }
    }

    /**
     * Last Status Code
     *
     *
     *
     * {domain{status_id}}
     *
     * @var int|null Domain: status_id Type: smallint
     */
    public int|null $ts_apiresp_last_status_code = null {
        get => $this->ts_apiresp_last_status_code;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_last_status_code', $value);
            $this->ts_apiresp_last_status_code = $value;
        }
    }

    /**
     * Last Error Message
     *
     *
     *
     * {domain{message}}
     *
     * @var string|null Domain: message Type: text
     */
    public string|null $ts_apiresp_last_error_message = null {
        get => $this->ts_apiresp_last_error_message;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_last_error_message', $value);
            $this->ts_apiresp_last_error_message = $value;
        }
    }

    /**
     * Last Response (JSON)
     *
     *
     *
     *
     *
     * @var mixed Type: json
     */
    public mixed $ts_apiresp_last_response_json = null {
        get => $this->ts_apiresp_last_response_json;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_last_response_json', $value);
            $this->ts_apiresp_last_response_json = $value;
        }
    }

    /**
     * Last Response Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ts_apiresp_last_response_code = null {
        get => $this->ts_apiresp_last_response_code;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_last_response_code', $value);
            $this->ts_apiresp_last_response_code = $value;
        }
    }

    /**
     * Inserted Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $ts_apiresp_inserted_timestamp = null {
        get => $this->ts_apiresp_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_inserted_timestamp', $value);
            $this->ts_apiresp_inserted_timestamp = $value;
        }
    }

    /**
     * Inserted User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $ts_apiresp_inserted_user_id = null {
        get => $this->ts_apiresp_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ts_apiresp_inserted_user_id', $value);
            $this->ts_apiresp_inserted_user_id = $value;
        }
    }
}
