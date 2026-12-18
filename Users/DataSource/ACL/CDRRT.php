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

class CDRRT extends DataSource
{
    public $db_link;
    public $db_link_flag;
    public $pk = ['table_type', 'table_id'];
    public $columns;
    public $orderby;
    public $limit;
    public $single_row = false;
    public $single_value;
    public $options_map = [];
    public $column_prefix;

    public $cache = true;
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
        $sql = \SQL2::parseSQLFileStatic('/Numbers/Users/Users/SQL/ACL/CDRRT.object.sql', [
            'tenant_id' => \Tenant::id(),
            'roles' => $parameters['roles'] ?? [],
            'teams' => $parameters['teams'] ?? [],
            'realms' => $parameters['realms'] ?? [],
            'domains' => $parameters['domains'] ?? [],
            'classifications' => $parameters['classifications'] ?? [],
        ]);
        $this->query->withRecursive('roles_recursive_acl', ['table_type', 'table_id'], $sql, ['alias' => 'a']);
        $this->query->columns([
            'table_type' => 'a.table_type',
            'table_id' => 'a.table_id',
            'level_id' => 'a.level_id',
        ]);
        $this->query->orderby(['table_type' => SORT_ASC, 'level_id' => SORT_ASC, 'table_id' => SORT_ASC]);
    }

    public function process($data, $options = [])
    {
        unset($data['__blank']);
        foreach ($data as $k => $v) {
            $data[$k] = array_keys($v);
        }
        return $data;
    }
}
