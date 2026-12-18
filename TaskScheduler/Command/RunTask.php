<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\TaskScheduler\Command;

use Numbers\Backend\System\ShellCommand\Class2\ShellCommands;
use Numbers\Users\TaskScheduler\Model\Tasks;

class RunTask extends ShellCommands
{
    public $code = 'TS::RUN_TASK';
    public $name = 'T/S Run Task (Command)';
    public $command = 'ts_run_task';
    public $columns = [
        'tenant_id' => ['required' => true, 'name' => 'Tenant #', 'domain' => 'tenant_id', 'force_db_reload' => true],
        'task_code' => ['required' => true, 'name' => 'Task Code', 'domain' => 'code'],
        'date' => ['sometimes' => true, 'name' => 'Date', 'type' => 'date', 'null' => true],
    ];

    public function execute(array $parameters, array $options = []): array
    {
        $class = Tasks::getSingleStatic([
            'where' => [
                'ts_task_code' => $parameters['task_code'],
            ]
        ])['ts_task_model'] ?? null;
        if (empty($class)) {
            throw new \Exception('Task code not found!');
        }
        // now we simply run a task
        $task = new $class($parameters, $options);
        return $task->process($options);
    }
}
