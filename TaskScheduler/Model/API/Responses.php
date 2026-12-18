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

use Object\Table;

class Responses extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'TS';
    public $title = 'T/S API Responses';
    public $name = 'ts_api_responses';
    public $pk = ['ts_apiresp_tenant_id', 'ts_apiresp_id'];
    public $tenant = true;
    public $module;
    public $orderby = [
        'ts_apiresp_id' => SORT_DESC
    ];
    public $limit;
    public $column_prefix = 'ts_apiresp_';
    public $columns = [
        'ts_apiresp_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ts_apiresp_id' => ['name' => 'Response #', 'domain' => 'big_id_sequence'],
        // ids and codes
        'ts_apiresp_record_01_id' => ['name' => 'Record # (1)', 'domain' => 'big_id', 'null' => true],
        'ts_apiresp_record_02_id' => ['name' => 'Record # (2)', 'domain' => 'big_id', 'null' => true],
        'ts_apiresp_record_03_id' => ['name' => 'Record # (3)', 'domain' => 'big_id', 'null' => true],
        'ts_apiresp_record_04_code' => ['name' => 'Record Code (4)', 'domain' => 'code', 'null' => true],
        'ts_apiresp_record_05_code' => ['name' => 'Record Code (5)', 'domain' => 'code', 'null' => true],
        'ts_apiresp_record_06_code' => ['name' => 'Record Code (6)', 'domain' => 'code', 'null' => true],
        // module
        'ts_apiresp_module_code' => ['name' => 'Module Code', 'domain' => 'module_code'],
        'ts_apiresp_type' => ['name' => 'Type', 'domain' => 'code'],
        // status
        'ts_apiresp_status' => ['name' => 'Status', 'domain' => 'code'],
        'ts_apiresp_last_status_code' => ['name' => 'Last Status Code', 'domain' => 'status_id'],
        'ts_apiresp_last_error_message' => ['name' => 'Last Error Message', 'domain' => 'message'],
        'ts_apiresp_last_response_json' => ['name' => 'Last Response (JSON)', 'type' => 'json', 'null' => true],
        'ts_apiresp_last_response_code' => ['name' => 'Last Response Code', 'domain' => 'code', 'null' => true],
    ];
    public $constraints = [
        'ts_api_responses_pk' => ['type' => 'pk', 'columns' => ['ts_apiresp_tenant_id', 'ts_apiresp_id']],
    ];
    public $indexes = [];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = false;
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $who = [
        'inserted' => true,
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
