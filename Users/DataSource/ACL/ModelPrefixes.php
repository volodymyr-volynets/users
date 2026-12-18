<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\DataSource\ACL;

use Object\DataSource;
use Object\Query\Builder;

class ModelPrefixes extends DataSource
{
    public $db_link;
    public $db_link_flag;
    public $pk = ['table_type', 'table_id', 'table_index'];
    public $columns;
    public $orderby;
    public $limit;
    public $single_row = false;
    public $single_value;
    public $options_map = [];
    public $column_prefix;

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $primary_model;
    public $parameters = [
        'roles' => ['name' => 'Role #', 'domain' => 'role_id[]'],
        'teams' => ['name' => 'Team #', 'domain' => 'team_id[]'],
        'realms' => ['name' => 'Realm #', 'domain' => 'realm_id[]'],
        'domains' => ['name' => 'Domain #', 'domain' => 'domain_id[]'],
        'classifications' => ['name' => 'Domain #', 'domain' => 'classification_id[]'],
    ];

    public function query($parameters, $options = [])
    {
        $this->query = new Builder('default');
        $sql = \SQL2::parseSQLFileStatic('/Numbers/Users/Users/SQL/ACL/ModelPrefixes.object.sql', [
            'tenant_id' => \Tenant::id(),
            'roles' => $parameters['roles'] ?? [],
            'teams' => $parameters['teams'] ?? [],
            'realms' => $parameters['realms'] ?? [],
            'domains' => $parameters['domains'] ?? [],
            'classifications' => $parameters['classifications'] ?? [],
        ]);
        $this->query->withRecursive('model_prefixes_recursive_acl', ['table_type', 'table_id', 'table_index'], $sql, ['alias' => 'a']);
        $this->query->columns([
            'table_type' => 'a.table_type',
            'table_id' => 'a.table_id',
            'table_index' => 'a.table_index',
            'prefixed_models' => 'a.prefixed_models',
            'model_code' => 'a.model_code',
        ]);
        $this->query->orderby(['table_type' => SORT_ASC, 'table_id' => SORT_ASC, 'table_index' => SORT_ASC]);
    }

    public function process($data, $options = [])
    {
        unset($data['__blank']);
        return $data;
    }

    public function getProcessedSortedColumns(array $options = [])
    {
        $data = $this->get($options);
        $result = [
            'prefixes_full' => [],
            'prefixes_partial' => [],
            'models_full' => [],
            'models_by_module_ids' => [],
            'models_by_module_codes' => [],
        ];
        foreach ($data as $k => $v) {
            foreach ($v as $k2 => $v2) {
                foreach ($v2 as $k3 => $v3) {
                    if (!empty($v3['prefixed_models'])) {
                        $exploded = explode("\n", $v3['prefixed_models']);
                        foreach ($exploded as $v4) {
                            $prefix = trim($v4);
                            if (strpos($prefix, '*') === false) {
                                $result['prefixes_full'][$prefix] = $prefix;
                            } else {
                                $result['prefixes_partial'][rtrim($prefix, '*')] = rtrim($prefix, '*');
                            }
                        }
                    } elseif (!empty($v3['model_code'])) {
                        $model_code = trim($v3['model_code']);
                        $result['models_full'][$model_code] = $model_code;
                        $exploded = explode('::', $k3);
                        $result['models_by_module_ids'][$exploded[1]][$model_code] = $model_code;
                        $result['models_by_module_codes'][$exploded[0]][$model_code] = $model_code;
                    } else {
                        throw \Exception('Empty prefixes and model!');
                    }
                }
            }
        }
        return $result;
    }
}
