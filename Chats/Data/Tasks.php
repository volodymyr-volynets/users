<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Chats\Data;

use Object\Import;

class Tasks extends Import
{
    public $data = [
        'tasks' => [
            'options' => [
                'pk' => ['ts_task_code'],
                'model' => '\Numbers\Users\TaskScheduler\Model\Collection\Tasks',
                'method' => 'save'
            ],
            'data' => [
                [
                    'ts_task_code' => 'C5_CHAT_REPLIES_POSTPONED',
                    'ts_task_name' => 'C/5 Postponed Chat Replies',
                    'ts_task_model' => '\Numbers\Users\Chats\Task\PostponedChatReplies',
                    'ts_task_inactive' => 0,
                    '\Numbers\Users\TaskScheduler\Model\TaskParameters' => []
                ],
            ],
        ],
    ];
}
