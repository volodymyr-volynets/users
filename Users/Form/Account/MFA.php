<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Form\Account;

use Object\Form\Wrapper\Base;
use Numbers\Users\Users\Helper\User\Notifications;
use Numbers\Users\Users\Model\Users;
use Numbers\Users\Users\Model\MFA\UserMFAOptions;
use Object\Validator\Phone;
use Helper\QRCode;
use Numbers\Users\Users\Model\Settings;

class MFA extends Base
{
    public $form_link = 'um_account_mfa';
    public $module_code = 'UM';
    public $title = 'U/M Account MFA';
    public $options = [
        'segment' => self::SEGMENT_FORM,
        'actions' => [
            'refresh' => true,
            'back' => true,
        ],
    ];
    public $containers = [
        'top' => ['default_row_type' => 'grid', 'order' => 100],
        'buttons' => ['default_row_type' => 'grid', 'order' => 200],
    ];
    public $rows = [];
    public $elements = [
        'top' => [
            'qr_code' => [
                'qr_code' => ['order' => 1, 'row_order' => 100, 'label_name' => 'Scan with the app!', 'domain' => 'name', 'percent' => 100, 'custom_renderer' => 'self::renderQRCode'],
            ],
            'secret' => [
                'secret' => ['order' => 1, 'row_order' => 200, 'label_name' => 'Secret', 'loc' => 'NF.Form.Secret', 'domain' => 'password_input', 'required' => true, 'percent' => 100, 'method_renderer' => 'self::renderFieldValueMethodRenderer']
            ],
            'last_mfa_code' => [
                'last_mfa_code' => ['order' => 1, 'row_order' => 300, 'label_name' => 'MFA Code', 'loc' => 'NF.Form.MFACode', 'domain' => 'mfa_code', 'percent' => 100, 'required' => true, 'maxlength' => 6, 'autofocus' => true]
            ],
        ],
        'buttons' => [
            self::WIDE_BUTTONS => [
                self::BUTTON_SUBMIT => self::BUTTON_SUBMIT_DATA,
            ],
        ]
    ];
    public $loc = [
        'NF.Form.GenerateCode' => 'Generate Code',
        'NF.Form.SubmitCode' => 'Submit Code',
    ];
    public function refresh(& $form)
    {
        if (empty($form->values['um_mfatype_code'])) {
            $form->values['um_mfatype_code'] = \User::get('um_user_um_mfatype_code');
        }
        if (empty($form->values['secret'])) {
            $crypt1 = new \Crypt('default');
            $form->values['secret'] = $crypt1->passwordStringGenerate(16);
        }
    }

    public function validate(& $form)
    {
        if ($form->hasErrors()) {
            return;
        }
        // validate TOTP
        $crypt2 = new \Crypt('totp');
        $result = $crypt2->totpSetSettings($form->values['secret'], 6, 30)->totpValidate($form->values['last_mfa_code'], 1);
        if (!$result) {
            $form->error(DANGER, loc('NF.Error.InvalidValues', 'Invalid value(s)!'), 'last_mfa_code');
            return;
        }
        // save
        $crypt1 = new \Crypt('default');
        $secret_encrypted = $crypt1->encrypt($form->values['secret'], null, true);
        $result = Users::collectionStatic()->merge([
            'um_user_tenant_id' => \Tenant::id(),
            'um_user_id' => \User::id(),
            'um_user_totp_encrypted' => $secret_encrypted,
        ], [
            'skip_optimistic_lock' => true,
        ]);
        if ($result['success']) {
            $secret_encrypted = \User::set('um_user_totp_encrypted', $secret_encrypted);
            $form->values['last_mfa_code'] = '';
            $form->error(SUCCESS, loc("NF.Message.OperationExecutedSuccessfully", "Operation has been successfully executed!"));
        }
    }

    public function renderQRCode(& $form, & $options, & $value, & $neighbouring_values)
    {
        $settings = Settings::getSingleStatic();
        $crypt2 = new \Crypt('totp');
        $url = $crypt2->totpSetSettings($form->values['secret'], 6, 30)->totpGetDeepLinkUrl(\User::get('email'), $settings['um_setting_totp_issuer'] ?? 'NumbersSoft Inc');
        return QRCode::renderQRCode($url);
    }

    public function renderFieldValueMethodRenderer(& $form, & $options, & $value, & $neighbouring_values)
    {
        $id = $options['options']['id'];
        $result = [
            'left' => loc('NF.Form.Key', 'Key'),
            'value' => $value,
            'right' => [],
        ];
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.View', 'View'), 'onclick' => "$('#" . $id . "').attr('type', 'input');"]);
        $result['right'][] = \HTML::a(['href' => 'javascript:void(0);', 'value' => loc('NF.Form.Copy', 'Copy'), 'onclick' => "Numbers.Form.copyToClipboard($('#" . $id . "').val());"]);
        return \HTML::inputGroup($result);
    }
}
