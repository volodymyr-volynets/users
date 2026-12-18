<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\TaskScheduler\Controller\External;

use Numbers\Users\TaskScheduler\Abstract2\Task;
use Numbers\Users\TaskScheduler\Model\Executed\Jobs;
use Numbers\Users\TaskScheduler\Model\Tasks;
use Numbers\Users\Users\Model\User\Authorize;
use Object\Controller;
use Numbers\Users\Users\Model\Users;

class SingleTenantJob extends Controller
{
    public $title = 'Single Tenant Job';
    public function actionIndex()
    {
        $result = [
            'success' => false,
            'error' => []
        ];
        do {
            $input = \Request::input();
            if (empty($input['__token'])) {
                $result['error'][] = 'Token?';
                break;
            }
            $crypt_model = new \Crypt();
            if (($crypt_result = $crypt_model->tokenValidate($input['__token'])) === false) {
                $result['error'][] = 'Token?';
                break;
            }
            // execution limit 1 hour
            set_time_limit(3600);
            // 2GB memory limit
            ini_set('memory_limit', '2048M');
            // set tenant
            \Tenant::setOverrideTenantId((int) $crypt_result['id']);
            //$exec_job_id = (int) $crypt_result['data'];
            $exec_tenant_id = (int) $crypt_result['id'];
            // login as user
            $user = Users::getSingleStatic([
                'where' => [
                    'um_user_tenant_id' => $exec_tenant_id,
                    'um_user_code' => $crypt_result['token']
                ]
            ]);
            $authorize = Authorize::authorizeWithUserId($user['um_user_id'], true);
            if (!$authorize['success']) {
                $result['error'][] = 'User?';
                break;
            }
            // insert into database
            $sequence_model = new Jobs();
            $ts_execjb_id = $sequence_model->sequence('ts_execjb_id', 'nextval', $exec_tenant_id);
            $datetime = \Format::now('datetime');
            $execute_job_model = Jobs::collectionStatic();
            $executed_jobs_result = $execute_job_model->merge([
                'ts_execjb_tenant_id' => $exec_tenant_id,
                'ts_execjb_id' => $ts_execjb_id,
                'ts_execjb_job_id' => null,
                'ts_execjb_status' => 20,
                'ts_execjb_daemon_code' => $crypt_result['data']['ts_daemon_code'],
                'ts_execjb_task_code' => $crypt_result['data']['ts_task_code'],
                'ts_execjb_name' => 'Realtime Job',
                'ts_execjb_datetime' => $datetime,
                'ts_execjb_user_id' => $user['um_user_id'],
                'ts_execjb_cron_expression' => '*/5 * * * * * *',
                'ts_execjb_timezone_code' => $crypt_result['data']['in_timezone_code'],
                'ts_execjb_parameters' => $crypt_result['data']['ts_task_parameters'],
                'ts_execjb_module_id' => $crypt_result['data']['tm_module_id'],
                'ts_execjb_inactive' => 0,
            ]);
            // if we inserted
            if (!$executed_jobs_result['success']) {
                $result['error'] = array_merge($result['error'], $executed_jobs_result['error']);
                break;
            }
            // set module #
            if (!empty($crypt_result['data']['tm_module_id'])) {
                \Application::$controller->module_id = $crypt_result['data']['tm_module_id'];
            }
            // execute task
            $class = $crypt_result['data']['ts_task_model'];
            $job_model = new $class($crypt_result['data']['ts_task_parameters']);
            // set time
            Task::$now = $datetime;
            $job_result = $job_model->process([
                'datetime' => $datetime,
                'timezone_code' => $crypt_result['data']['in_timezone_code'],
                'task_code' => $crypt_result['data']['ts_task_code'],
            ]);
            if (!$job_result['success']) {
                $result['error'] = array_merge($result['error'], $job_result['error']);
                // update job
                $execute_job_model->merge([
                    'ts_execjb_tenant_id' => $exec_tenant_id,
                    'ts_execjb_id' => $ts_execjb_id,
                    'ts_execjb_status' => 40,
                    'ts_execjb_result' => $job_result,
                ]);
                break;
            } else {
                // update job
                $execute_job_model->merge([
                    'ts_execjb_tenant_id' => $exec_tenant_id,
                    'ts_execjb_id' => $ts_execjb_id,
                    'ts_execjb_status' => 30,
                    'ts_execjb_result' => $job_result,
                ]);
            }
            // success
            $result['success'] = true;
        } while (0);
        \Layout::renderAs($result, 'application/json');
    }
}
