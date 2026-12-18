#!/usr/bin/env php -c/usr/local/etc/php/8.1/phpd.ini
<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

use Helper\Cmd;
use System\Daemons;
use System\Config;
use Numbers\Tenants\Tenants\Helper\Db;
use Numbers\Tenants\Tenants\Model\GlobalModel\TenantChanges;
use Helper\cURL;
use Numbers\Tenants\Tenants\Model\Tenants;

// silence deprecated and notices
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);

define('DAEMON_NAME', 'nf_c5_chats_tenantd');

define('DAEMON_UID', 1500);
define('DAEMON_GID', 1500);

define('DAEMON_FORK', empty($argv[1]) || !in_array('--no-pcntl_fork', $argv));

if (DAEMON_FORK) {
    define('DAEMON_PID', '/var/run/' . DAEMON_NAME . '.pid');
} else {
    define('DAEMON_PID', null);
}

define('MAX_RESULT', 100);
define('MIN_SLEEP', 2);
define('MAX_SLEEP', 5);

// must change working directory to public_html
chdir('../../../../../../public_html');

define('DAEMON_ROOT', getcwd());

// autoloading composer first
if (file_exists('../libraries/vendor/autoload.php')) {
    require('../libraries/vendor/autoload.php');
}

// running application
require('../libraries/vendor/numbers/framework/Application.php');
Application::run([
    '__run_only_bootstrap' => 2,
    '__ini_additional_settings' => [
        'db.default.servers.1.persistent' => 1,
        'flag.global.session.start' => 0,
        // disable
        'log.default.db.enabled' => 0,
        'log.file.logs.enabled' => 0,
        //'websockets.default.autoconnect' => 1,
    ]
]);

// disable debug
Debug::$debug = false;

// load additional configuration
$ini_config = Config::ini(__DIR__ . DIRECTORY_SEPARATOR . 'nf_c5_chats_tenantd.ini', Application::get('environment'));

$ini_settings = [
    'memory_limit' => Application::get('daemon.nf_c5_chats_tenantd.memory_limit') ?? $ini_config['daemon']['nf_c5_chats_tenantd']['memory_limit'] ?? '512M',
    'set_time_limit' => Application::get('daemon.nf_c5_chats_tenantd.set_time_limit') ?? $ini_config['daemon']['nf_c5_chats_tenantd']['set_time_limit'] ?? 0,
    'run_min_seconds' => Application::get('daemon.nf_c5_chats_tenantd.run_min_seconds') ?? $ini_config['daemon']['nf_c5_chats_tenantd']['run_min_seconds'] ?? 2,
];

define('DAEMON_LOG', Application::get('daemon.nf_c5_chats_tenantd.error_log') ?? $ini_config['daemon']['nf_c5_chats_tenantd']['error_log'] ?? '/var/log/nf_c5_chats_tenantd.log');
define('DAEMON_DEBUG', Application::get('daemon.nf_c5_chats_tenantd.debug') ?? $ini_config['daemon']['nf_c5_chats_tenantd']['debug'] ?? false);

// increase in memory and unlimited execution time
ini_set('memory_limit', $ini_settings['memory_limit']);
set_time_limit($ini_settings['set_time_limit']);
$ini_settings['max_memory_in_bytes'] = Memory2::getMaxStatic();

// main try/catch block
try {
    // init the daemon
    Daemons::initialize();

    // init socket io
    $web_socket_settings = Application::get('websockets.default');
    $socketio = new WebSockets('default', $web_socket_settings['submodule'], $web_socket_settings);

    $locks = [];

    // main loop
    Daemons::loop(function () use ($socketio, $locks, $ini_settings) {
        // start of a loop
        $start = microtime(true);
        if (DAEMON_DEBUG) {
            error_log("nf_c5_chats_tenantd: Loop started on " . date('Y-m-d H:i:s'), 0);
        }
        // load from global tenant changes
        $global_tenant_changes = TenantChanges::queryBuilderStatic([
            'alias' => 'a',
        ])
            ->select()
            ->columns([
                'tm_tntchange_tm_database_code' => 'a.tm_tntchange_tm_database_code',
                'tm_tntchange_tm_tenant_id' => 'a.tm_tntchange_tm_tenant_id',
                'tm_tntchange_tm_module_id' => 'a.tm_tntchange_tm_module_id',
                'tm_tenant_code' => 'MAX(b.tm_tenant_code)',
                'tm_tntchange_counter' => 'SUM(tm_tntchange_counter)',
                'tm_tntchange_id_max' => 'MAX(tm_tntchange_id)',
            ])
            ->join('LEFT', new Tenants(), 'b', 'ON', [
                ['AND', ['a.tm_tntchange_tm_tenant_id', '=', 'b.tm_tenant_id', true], false],
            ])
            ->groupBy(['tm_tntchange_tm_database_code', 'tm_tntchange_tm_tenant_id', 'tm_tntchange_tm_module_id'])
            ->whereMultiple('AND', [
                'tm_tntchange_tm_tntcngtype_code' => 'C5_CHAT_MESSAGE',
                'tm_tntchange_tm_tntcngstatus_id' => 10,
            ])
            ->orderBy(['tm_tntchange_counter' => SORT_DESC])
            ->query(['tm_tntchange_tm_database_code', 'tm_tntchange_tm_tenant_id', 'tm_tntchange_tm_module_id']);
        // loop through all tenant changes
        $crypt_model = new Crypt();
        $executed_jobs_threads = [];
        foreach ($global_tenant_changes['rows'] as $k => $v) {
            foreach ($v as $k2 => $v2) {
                foreach ($v2 as $k3 => $v3) {
                    $host = Request::tenantHost(strtolower($v3['tm_tenant_code']));
                    $url = $host . 'Numbers/Users/TaskScheduler/Controller/External/SingleTenantJob?__token=' . $crypt_model->tokenCreate(
                        $k2,
                        'AI_ASSISTANT',
                        [
                            'tm_database_code' => $k,
                            'tm_tenant_id' => $k2,
                            'tm_module_id' => $k3,
                            'um_user_code' => 'AI_ASSISTANT',
                            'ts_daemon_code' => 'TS_DEFAULT',
                            'ts_task_code' => 'C5_CHAT_REPLIES_POSTPONED',
                            'in_timezone_code' => 'America/Toronto',
                            'ts_task_model' => '\Numbers\Users\Chats\Task\PostponedChatReplies',
                            'ts_task_parameters' => []
                        ]
                    );
                    if (DAEMON_DEBUG) {
                        error_log("nf_c5_chats_tenantd: host url: " . $url, 0);
                    }
                    $executed_jobs_threads[] = [
                        'url' => $url
                    ];
                    // update to processed
                    $update_result = TenantChanges::queryBuilderStatic(['alias' => 'a'])
                        ->update()
                        ->set([
                            'tm_tntchange_tm_tntcngstatus_id' => 30
                        ])
                        ->where('AND', ['tm_tntchange_id', '<=', $v3['tm_tntchange_id_max']])
                        ->where('AND', ['tm_tntchange_tm_tntcngstatus_id', '=', 10])
                        ->query();
                }
            }
        }
        if (!empty($executed_jobs_threads)) {
            $curl_result = cURL::multiExecGet($executed_jobs_threads, ['json' => true]);
            if (!$curl_result['success']) {
                // logging
                if (DAEMON_DEBUG) {
                    error_log("nf_c5_chats_tenantd: cURL error: " . implode(', ', $curl_result['error']), 0);
                }
            }
        }
        // free up memory
        if (Daemons::checkMemoryIfUsed($ini_settings['max_memory_in_bytes'])) {
            throw new Exception('Memory over limit!');
        }
        // sleep if faster
        Daemons::pauseExecutionIfLess($start, $ini_settings['run_min_seconds']);
        // logging
        if (DAEMON_DEBUG) {
            error_log("nf_c5_chats_tenantd: Loop ended on: " . date('Y-m-d H:i:s'), 0);
        }
    });
} catch (Exception $e) {
    Cmd::message($e->getMessage(), 'red');
}

// destroy the daemon
Daemons::destroy();

// close socket connection
$socketio->close();
