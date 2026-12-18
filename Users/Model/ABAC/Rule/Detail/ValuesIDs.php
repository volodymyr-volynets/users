<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Model\ABAC\Rule\Detail;

use Object\Table;

class ValuesIDs extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'UM';
    public $title = 'U/M ABAC Rule Detail Value IDs';
    public $name = 'um_abac_rule_detail_value_ids';
    public $pk = ['um_abacruldetvaids_tenant_id', 'um_abacruldetvaids_um_abacrule_id', 'um_abacruldetvaids_um_abacruldetail_id', 'um_abacruldetvaids_value_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'um_abacruldetvaids_';
    public $columns = [
        'um_abacruldetvaids_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'um_abacruldetvaids_um_abacrule_id' => ['name' => 'Rule #', 'domain' => 'rule_id'],
        'um_abacruldetvaids_um_abacruldetail_id' => ['name' => 'Detail #', 'domain' => 'detail_id'],
        'um_abacruldetvaids_value_id' => ['name' => 'Value #', 'domain' => 'big_id'],
    ];
    public $constraints = [
        'um_abac_rule_detail_value_ids_pk' => ['type' => 'pk', 'columns' => ['um_abacruldetvaids_tenant_id', 'um_abacruldetvaids_um_abacrule_id', 'um_abacruldetvaids_um_abacruldetail_id', 'um_abacruldetvaids_value_id']],
        'um_abacruldetvaids_um_abacruldetail_id_fk' => [
            'type' => 'fk',
            'columns' => ['um_abacruldetvaids_tenant_id', 'um_abacruldetvaids_um_abacrule_id', 'um_abacruldetvaids_um_abacruldetail_id'],
            'foreign_model' => '\Numbers\Users\Users\Model\ABAC\Rule\Details',
            'foreign_columns' => ['um_abacruldetail_tenant_id', 'um_abacruldetail_um_abacrule_id', 'um_abacruldetail_id']
        ],
    ];
    public $history = false;
    public $audit = false;
    public $options_map = [];
    public $options_active = [];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}
