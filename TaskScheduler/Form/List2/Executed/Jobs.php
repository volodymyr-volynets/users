<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\TaskScheduler\Form\List2\Executed;

use Object\Form\Wrapper\List2;

class Jobs extends List2
{
    public $form_link = 'ts_executed_jobs_list';
    public $module_code = 'TS';
    public $title = 'T/S Executed Jobs List';
    public $options = [
        'segment' => self::SEGMENT_LIST,
        'actions' => [
            'refresh' => true,
            'new' => false,
            'import' => false,
            'filter_sort' => ['value' => 'Filter/Sort', 'sort' => 32000, 'icon' => 'fa-solid fa-filter', 'onclick' => 'Numbers.Form.listFilterSortToggle(this);']
        ]
    ];
    public $containers = [
        'tabs' => ['default_row_type' => 'grid', 'order' => 1000, 'type' => 'tabs', 'class' => 'numbers_form_filter_sort_container'],
        'filter' => ['default_row_type' => 'grid', 'order' => 1500],
        'sort' => self::LIST_SORT_CONTAINER,
        self::LIST_CONTAINER => ['default_row_type' => 'grid', 'order' => PHP_INT_MAX],
    ];
    public $rows = [
        'tabs' => [
            'filter' => ['order' => 100, 'label_name' => 'Filter'],
            'sort' => ['order' => 200, 'label_name' => 'Sort'],
        ]
    ];
    public $elements = [
        'tabs' => [
            'filter' => [
                'filter' => ['container' => 'filter', 'order' => 100]
            ],
            'sort' => [
                'sort' => ['container' => 'sort', 'order' => 100]
            ]
        ],
        'filter' => [
            'full_text_search' => [
                'full_text_search' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Text Search', 'full_text_search_columns' => ['a.ts_execjb_name'], 'placeholder' => true, 'domain' => 'name', 'percent' => 100, 'null' => true],
            ]
        ],
        'sort' => [
            '__sort' => [
                '__sort' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Sort', 'domain' => 'code', 'details_unique_select' => true, 'percent' => 50, 'null' => true, 'method' => 'select', 'options' => self::LIST_SORT_OPTIONS, 'onchange' => 'this.form.submit();'],
                '__order' => ['order' => 2, 'label_name' => 'Order', 'type' => 'smallint', 'default' => SORT_ASC, 'percent' => 50, 'null' => true, 'method' => 'select', 'no_choose' => true, 'options_model' => '\Object\Data\Model\Order', 'onchange' => 'this.form.submit();'],
            ]
        ],
        self::LIST_BUTTONS => self::LIST_BUTTONS_DATA,
        self::LIST_CONTAINER => [
            'row1' => [
                'ts_execjb_id' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Execute #', 'domain' => 'big_id', 'percent' => 15],
                'ts_execjb_name' => ['order' => 2, 'label_name' => 'Name', 'domain' => 'name', 'percent' => 55],
                'ts_execjb_status' => ['order' => 3, 'label_name' => 'Status', 'domain' => 'type_id', 'percent' => 25, 'options_model' => '\Numbers\Users\TaskScheduler\Model\Executed\Statuses'],
                'ts_execjb_inactive' => ['order' => 4, 'label_name' => 'Inactive', 'type' => 'boolean', 'percent' => 5]
            ],
            'row2' => [
                'blank1' => ['order' => 0, 'label_name' => '', 'percent' => 15],
                'ts_execjb_daemon_code' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Daemon', 'domain' => 'type_code', 'percent' => 25, 'options_model' => '\Numbers\Users\TaskScheduler\Model\Daemons'],
                'ts_execjb_task_code' => ['order' => 2, 'label_name' => 'Task', 'domain' => 'group_code', 'percent' => 30, 'options_model' => '\Numbers\Users\TaskScheduler\Model\Tasks'],
                'ts_execjb_user_id' => ['order' => 3, 'label_name' => 'User', 'domain' => 'user_id', 'percent' => 30, 'options_model' => '\Numbers\Users\Users\Model\Users'],
            ],
            'row3' => [
                'blank2' => ['order' => 0, 'label_name' => '', 'percent' => 15],
                'ts_execjb_datetime' => ['order' => 1, 'row_order' => 300, 'label_name' => 'Execution Datetime', 'type' => 'timestamp', 'format' => 'datetime', 'null' => true, 'percent' => 25],
                'ts_execjb_cron_expression' => ['order' => 2, 'label_name' => 'Cron (Minutes)', 'domain' => 'code', 'percent' => 30],
                'ts_execjb_timezone_code' => ['order' => 3, 'label_name' => 'Timezone', 'domain' => 'timezone_code', 'percent' => 30],
            ]
        ]
    ];
    public $query_primary_model = '\Numbers\Users\TaskScheduler\Model\Executed\Jobs';
    public $list_options = [
        'pagination_top' => '\Numbers\Frontend\HTML\Form\Renderers\HTML\Pagination\Base',
        'pagination_bottom' => '\Numbers\Frontend\HTML\Form\Renderers\HTML\Pagination\Base',
        'default_limit' => 30,
        'default_sort' => [
            'ts_execjb_id' => SORT_DESC
        ]
    ];
    public const LIST_SORT_OPTIONS = [
        'ts_execjb_id' => ['name' => 'Execute #'],
        'ts_execjb_inserted_timestamp' => ['name' => 'Inserted'],
        'ts_execjb_name' => ['name' => 'Name'],
    ];
}
