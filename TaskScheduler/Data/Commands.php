<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\TaskScheduler\Data;

use Object\Import;

class Commands extends Import
{
    public $data = [
        'tasks' => [
            'options' => [
                'pk' => ['sm_shellcommand_code'],
                'model' => '\Numbers\Backend\System\ShellCommand\Model\ShellCommands',
                'method' => 'save'
            ],
            'data' => [
                [
                    'sm_shellcommand_code' => 'TS::RUN_TASK',
                    'sm_shellcommand_name' => 'T/S Run Task (Command)',
                    'sm_shellcommand_description' => 'Use this command to run task.',
                    'sm_shellcommand_model' => '\Numbers\Users\TaskScheduler\Command\RunTask',
                    'sm_shellcommand_command' => 'ts_run_task',
                    'sm_shellcommand_module_code' => 'TS',
                    'sm_shellcommand_inactive' => 0,
                ],
            ],
        ],
    ];
}
