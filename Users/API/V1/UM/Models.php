<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\API\V1\UM;

use Helper\Constant\HTTPConstants;
use Numbers\Users\Users\Model\User\Authorize;
use Object\Controller\API;
use Numbers\Users\Users\DataSource\ACL\CDRRT;
use Numbers\Users\Users\DataSource\ACL\ModelPrefixes;

class Models extends API
{
    public $group = ['UM', 'Operations', 'User Management'];
    public $name = 'U/M Models (API V1)';
    public $version = 'V1';
    public $base_url = '/API/V1/UM/Models';
    public $tenant = true;
    public $module = false;
    public $acl = [
        'public' => true,
        'authorized' => false,
        'permission' => false,
    ];

    public $loc = [];

    /**
     * Routes
     */
    public function routes()
    {
        \Route::api($this->name, $this->base_url, self::class, $this->route_options)
            ->acl('Public');
    }

    /**
     * Login API
     */
    public $postGetModels_name = 'Get models';
    public $postGetModels_description = 'Use this API to fetch from models.';
    public $postGetModels_columns = [
        'models::1M' => [
            'method' => ['required' => true, 'row_required' => true, 'domain' => 'method', 'name' => 'Method', 'loc' => 'NF.Form.Method'],
            'params' => ['sometimes' => true, 'type' => 'array', 'null' => true, 'name' => 'Params', 'loc' => 'NF.Form.Params'],
            'module_id' => ['sometimes' => true, 'name' => 'Module #', 'domain' => 'module_id', 'loc' => 'NF.Form.ModuleID'],
            'module_code' => ['sometimes' => true, 'name' => 'Module Code', 'domain' => 'module_code', 'loc' => 'NF.Form.ModuleCode'],
        ],
        'bearer_token' => ['required' => true, 'domain' => 'token', 'name' => 'Bearer Token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $postGetModels_result_danger = \Validator::RESULT_DANGER;
    public $postGetModels_result_success = Authorize::RESULT_SUCCESS;
    public function postGetModels()
    {
        $result = [
            'success' => false,
            'error' => [],
            'data' => []
        ];
        $jwt_crypt = new \Crypt('jwt');
        $decoded = $jwt_crypt->jwtDecodeStandalone($this->values['bearer_token']);
        if (!$decoded['success']) {
            return $this->finish(HTTPConstants::Status400BadRequest, $decoded);
        }
        // first we need to get all parents
        $cdrrt_extended = CDRRT::getStatic([
            'where' => ((array) $decoded['data']['per'] ?? []),
        ]);
        if (empty($cdrrt_extended)) {
            $result['error'][] = loc('NF.Error.InvalidValues', 'Invalid value(s)!');
            return $this->finish(HTTPConstants::Status400BadRequest, $result);
        }
        // if we have parents we fetch
        $data_source = new ModelPrefixes();
        $prefixes_extended = $data_source->getProcessedSortedColumns([
            'where' => $cdrrt_extended,
        ]);
        foreach ($this->values['models'] as $k => $v) {
            $method = explode('::', $v['method']);
            $method[1] ??= 'options';
            // first check full prefixes
            if (!empty($prefixes_extended['prefixes_full'][$method[0]])) {
                goto good_label;
            }
            // partial prefixes
            foreach ($prefixes_extended['prefixes_partial'] as $k2 => $v2) {
                if (strpos($method[0], $v2) !== false) {
                    goto good_label;
                }
            }
            // models
            $result['error'][] = 'Could not fetch model: ' . $method[0];
            $result['data'][$v['method']] = [];
            continue;

            good_label:
                        $v['params'] ??= [];
            $result['data'][$v['method']] = \Factory::model($method[0])->{$method[1]}($v['params']);
        }
        if (empty($result['error'])) {
            $result['success'] = true;
        }
        return $this->finish($result['success'] ? HTTPConstants::Status200OK : HTTPConstants::Status400BadRequest, $result);
    }
}
