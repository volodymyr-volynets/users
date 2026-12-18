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
use Numbers\Users\APIs\Model\BearerTokens;
use Numbers\Users\Users\Helper\User\Notifications;
use Numbers\Users\Users\Model\Users;
use Numbers\Users\Users\Model\User\Authorize;
use Object\Controller\API;
use Numbers\Users\Users\Model\MFA\UserMFAOptions;
use Object\Validator\Phone;

class Login extends API
{
    public $group = ['UM', 'Operations', 'User Management'];
    public $name = 'U/M Login (API V1)';
    public $version = 'V1';
    public $base_url = '/API/V1/UM/Login';
    public $tenant = true;
    public $module = false;
    public $acl = [
        'public' => true,
        'authorized' => false,
        'permission' => false,
    ];

    public $loc = [
        'NF.Message.BearerTokenSessionExpired' => 'Bearer token/session expired!',
        'NF.Message.UserNotFound' => 'User not found!',
        'NF.Message.CouldNotSetPassword' => 'Could not set password!',
    ];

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
    public $postLogin_name = 'Login';
    public $postLogin_description = 'Use this API to obtain bearer token for API usage.';
    public $postLogin_columns = [
        'username' => ['required' => true, 'domain' => 'username', 'name' => 'Username', 'loc' => 'NF.Form.Username'],
        'password' => ['required' => true, 'domain' => 'password_input', 'name' => 'Password', 'loc' => 'NF.Form.Password'],
        'token_type' => ['required' => true, 'domain' => 'type_code', 'name' => 'Token Type', 'loc' => 'NF.Form.TokenType', 'options_model' => '\Numbers\Users\Users\Model\Token\LoginTokenTypes'],
    ];
    public $postLogin_result_danger = \Validator::RESULT_DANGER;
    public $postLogin_result_success = Authorize::RESULT_SUCCESS;
    public function postLogin()
    {
        $result = Authorize::authorizeWithCredentials($this->values['username'], $this->values['password'], [
            'as_bearer' => $this->values['token_type'] == 'BEARER',
            'as_jwt' => $this->values['token_type'] == 'JWT',
            'token_type' => $this->values['token_type'],
            'token_audience' => ['auth', 'api'],
            'session_start' => true,
        ]);
        if ($result['success']) {
            // we need to unset encrypted TOTP
            unset($result['data']['um_user_totp_encrypted']);
            // mfa required
            $result['data']['mfa_required'] = false;
            if (in_array($result['data']['um_setting_um_mfasettyp_code'], ['ENABLED', 'ENFORCED']) || in_array($result['data']['um_user_um_mfasettyp_code'], ['ENABLED', 'ENFORCED'])) {
                $result['data']['mfa_required'] = true;
            }
            unset(
                $result['data']['um_setting_um_mfasettyp_code'],
                $result['data']['um_setting_um_mfatype_code'],
                $result['data']['um_user_um_mfasettyp_code'],
                $result['data']['um_user_um_mfatype_code'],
            );
            // options for MFA
            $result['data']['mfa_options'] = [];
            $mfa_options = \Factory::model(UserMFAOptions::class)->generateUserOptions([
                'user_data' => $result['data'],
            ]);
            foreach ($mfa_options as $k => $v) {
                $result['data']['mfa_options'][$k] = ['name' => $v['name']];
            }
        }
        // return
        return $this->finish($result['success'] ? HTTPConstants::Status200OK : HTTPConstants::Status400BadRequest, $result);
    }

    /**
     * Login API
     */
    public $postRefreshToken_name = 'Refresh Token';
    public $postRefreshToken_description = 'Use this API to refresh bearer token for API usage.';
    public $postRefreshToken_columns = [
        'refresh_token' => ['required' => true, 'domain' => 'token', 'name' => 'Refresh Token'],
    ];
    public $postRefreshToken_result_danger = \Validator::RESULT_DANGER;
    public $postRefreshToken_result_success = Authorize::RESULT_SUCCESS;
    public function postRefreshToken()
    {
        $crypt_jwt = new \Crypt('jwt');
        try {
            $decoded = $crypt_jwt->jwtVerifyStandalone($this->values['refresh_token'], ['refresh']);
            // fetch and validate
            $existing_refresh_token = BearerTokens::getSingleStatic([
                'where' => [
                    'a3_bearertoken_tenant_id' => $decoded['data']['tid'],
                    'a3_bearertoken_id' => $this->values['refresh_token'],
                    'a3_bearertoken_a3_beartoktype_code' => 'REFRESH',
                    'a3_bearertoken_expires;>=' => \Format::now('datetime'),
                ]
            ]);
            if (empty($existing_refresh_token)) {
                throw new \Exception('Refresh token expired or was used!');
            }
            // delete right after
            BearerTokens::collectionStatic()->delete([
                'a3_bearertoken_tenant_id' => $decoded['data']['tid'],
                'a3_bearertoken_id' => $this->values['refresh_token'],
                'a3_bearertoken_a3_beartoktype_code' => 'REFRESH',
            ]);
            $authorize_result = Authorize::authorizeWithUserId($decoded['data']['uid'], false);
            if (!$authorize_result['success']) {
                throw new \Exception('Unauthorized!');
            }
            $user = $authorize_result['data'];
            $bearer_token = $crypt_jwt->jwtEncodeStandalone([
                'tid' => \Tenant::id(),
                'uid' => $user['id'],
                'uip' => \Request::ip(),
                'una' => $user['name'],
                'sid' => session_id(),
                'shv' => true,
                'iat' => (int) \Format::now('unix'),
                'exp' => (int) \Format::now('unix', ['add_seconds' => \Session::$default_options['gc_maxlifetime']]),
                // permissions
                'per' => [
                    'organizations' => $user['organizations'],
                    'groups' => $user['group_ids'],
                    // permission based
                    'roles' => $user['role_ids'],
                    'teams' => $user['teams'],
                    'realms' => $user['realms'],
                    'domains' => $user['domains'],
                    'classifications' => $user['classifications'],
                ],
                // a must
                'aud' => $options['token_audience'] ?? ['auth'],
            ]);
            $refresh_token = $crypt_jwt->jwtEncodeStandalone([
                'tid' => \Tenant::id(),
                'uid' => $user['id'],
                'uip' => \Request::ip(),
                'sid' => session_id(),
                'shv' => false,
                'iat' => (int) \Format::now('unix'),
                'exp' => (int) \Format::now('unix', ['add_seconds' => 30 * 24 * 60 * 60]),
                // a must
                'aud' => ['refresh'],
            ]);
            // add token to db
            $bearer_token_result = BearerTokens::collectionStatic()->mergeMultiple([
                [
                    'a3_bearertoken_tenant_id' => \Tenant::id(),
                    'a3_bearertoken_id' => $bearer_token,
                    'a3_bearertoken_a3_beartoktype_code' => 'AUTH',
                    'a3_bearertoken_started' => \Format::now('timestamp'),
                    'a3_bearertoken_expires' => \Format::now('timestamp', ['add_seconds' => \Session::$default_options['gc_maxlifetime']]),
                    'a3_bearertoken_session_id' => session_id(),
                    'a3_bearertoken_user_id' => $user['id'],
                    'a3_bearertoken_user_ip' => \Request::ip(),
                    'a3_bearertoken_inactive' => 0
                ], [
                    'a3_bearertoken_tenant_id' => \Tenant::id(),
                    'a3_bearertoken_id' => $refresh_token,
                    'a3_bearertoken_a3_beartoktype_code' => 'REFRESH',
                    'a3_bearertoken_started' => \Format::now('timestamp'),
                    'a3_bearertoken_expires' => \Format::now('timestamp', ['add_seconds' => 30 * 24 * 60 * 60]),
                    'a3_bearertoken_session_id' => session_id(),
                    'a3_bearertoken_user_id' => $user['id'],
                    'a3_bearertoken_user_ip' => \Request::ip(),
                    'a3_bearertoken_inactive' => 0
                ]
            ]);
            if (!$bearer_token_result['success']) {
                throw new \Exception('Could not save tokens!');
            }
            return $this->finish(HTTPConstants::Status200OK, [
                'success' => true,
                'error' => [],
                'bearer_token' => $bearer_token,
                'refresh_token' => $refresh_token,
            ]);
        } catch (\Exception $e) {
            return $this->finish(HTTPConstants::Status401Unauthorized, [
                'success' => false,
                'error' => [$e->getMessage()],
                'data' => [],
            ]);
        }
    }

    /**
     * Check API
     */
    public $postCheck_name = 'Check';
    public $postCheck_description = 'Use this API to validate existing bearer token and get uesr data from sessions.';
    public $postCheck_columns = [
        'bearer_token' => ['required' => true, 'domain' => 'token', 'name' => 'Bearer Token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $postCheck_result_danger = \Validator::RESULT_DANGER;
    public $postCheck_result_success = RESULT_SUCCESS;
    public function postCheck()
    {
        if (session_status() != PHP_SESSION_ACTIVE) {
            return ['error' => ['Session is not active!']] + \Validator::RESULT_DANGER;
        }
        // simply check session
        if (!empty($_SESSION['numbers']['user'])) {
            return $this->finish(HTTPConstants::Status200OK, [
                'success' => true,
                'error' => [],
                'data' => $_SESSION['numbers']['user'],
            ]);
        } else {
            return $this->finish(HTTPConstants::Status401Unauthorized, [
                'success' => false,
                'error' => [loc('NF.Message.BearerTokenSessionExpired', 'Bearer token/session expired!')],
                'data' => [],
            ]);
        }
    }

    /**
     * Logout API
     */
    public $postLogout_name = 'Logout';
    public $postLogout_description = 'Use this API to invalidate bearer token.';
    public $postLogout_columns = [
        'bearer_token' => ['required' => true, 'domain' => 'token', 'name' => 'Bearer Token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $postLogout_result_danger = \Validator::RESULT_DANGER;
    public $postLogout_result_success = RESULT_SUCCESS;
    public function postLogout()
    {
        if (session_status() != PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        // todo invalidate bearer token
        return BearerTokens::collectionStatic()->merge([
            'a3_bearertoken_id' => $this->values['bearer_token'],
            'a3_bearertoken_inactive' => 1,
            'a3_bearertoken_expires' => \Format::now('timestamp'),
        ]);
    }

    /**
     * Password reset API
     */
    public $postPasswordReset_name = 'Password Reset';
    public $postPasswordReset_description = 'Use this API to reset password.';
    public $postPasswordReset_columns = [
        'username' => ['required' => true, 'domain' => 'username', 'name' => 'Username', 'loc' => 'NF.Form.Username'],
        'sm_notification_code' => ['name' => 'Notification Code', 'domain' => 'feature_code', 'null' => true, 'loc' => 'NF.Form.NotificationCode'],
    ];
    public $postPasswordReset_result_danger = \Validator::RESULT_DANGER;
    public $postPasswordReset_result_success = Authorize::RESULT_SUCCESS;
    public function postPasswordReset()
    {
        $datasource = new \Numbers\Users\Users\DataSource\Login();
        $user = $datasource->get(['where' => ['username' => $this->values['username']]]);
        if (!empty($user)) {
            // default notification
            if (empty($this->values['sm_notification_code'])) {
                $this->values['sm_notification_code'] = 'UM::EMAIL_RESET_PASSWORD';
            }
            $result = Notifications::sendPasswordResetEmail($user['id'], $this->values['sm_notification_code']);
            return $this->finish($result['success'] ? HTTPConstants::Status200OK : HTTPConstants::Status400BadRequest, $result);
        } else {
            return $this->finish(HTTPConstants::Status400BadRequest, [
                'success' => false,
                'error' => [loc('NF.Message.UserNotFound', 'User not found!')],
            ]);
        }
    }

    /**
     * Set password API
     */
    public $postSetPassword_name = 'Set password';
    public $postSetPassword_description = 'Use this API to set password.';
    public $postSetPassword_columns = [
        'password' => ['required' => true, 'domain' => 'password_input', 'name' => 'Password', 'loc' => 'NF.Form.Password'],
        'token' => ['required' => true, 'domain' => 'token', 'name' => 'Token', 'loc' => 'NF.Form.Token'],
        'sm_notification_code' => ['name' => 'Notification Code', 'domain' => 'feature_code', 'null' => true, 'loc' => 'NF.Form.NotificationCode'],
    ];
    public $postSetPassword_result_danger = \Validator::RESULT_DANGER;
    public $postSetPassword_result_success = Authorize::RESULT_SUCCESS;
    public function postSetPassword()
    {
        $crypt_jwt = new \Crypt('jwt');
        $decoded = $crypt_jwt->jwtDecodeStandalone($this->values['token']);
        if (!$decoded['success'] || !in_array('auth', $decoded['data']['aud'] ?? [])) {
            return $this->finish(HTTPConstants::Status401Unauthorized, [
                'success' => false,
                'error' => [loc('NF.Message.BearerTokenSessionExpired', 'Bearer token/session expired!')],
            ]);
        }
        $crypt = new \Crypt();
        $result = Users::collectionStatic()->merge(
            [
                'um_tenant_id' => $decoded['data']['tid'],
                'um_user_id' => $decoded['data']['uid'],
                'um_user_login_password' => $crypt->passwordHash($this->values['password'])
            ],
            [
                'skip_optimistic_lock' => true
            ]
        );
        if ($result['success']) {
            // default notification
            if (empty($this->values['sm_notification_code'])) {
                $this->values['sm_notification_code'] = 'UM::EMAIL_PASSWORD_CHANGED';
            }
            $result = Notifications::sendPasswordChangeEmail($decoded['data']['uid'], $this->values['sm_notification_code']);
            return $this->finish($result['success'] ? HTTPConstants::Status200OK : HTTPConstants::Status400BadRequest, $result);
        } else {
            return $this->finish(HTTPConstants::Status400BadRequest, [
                'success' => false,
                'error' => [loc('NF.Message.CouldNotSetPassword', 'Could not set password!')],
            ]);
        }
    }

    /**
     * MFA Send
     */
    public $postMFASend_name = 'MFA Send';
    public $postMFASend_description = 'Use this API to send MFA code.';
    public $postMFASend_columns = [
        'um_mfatype_code' => ['required' => true, 'name' => 'Type Code', 'domain' => 'group_code'],
        'bearer_token' => ['required' => true, 'domain' => 'token', 'name' => 'Bearer Token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $postMFASend_result_danger = \Validator::RESULT_DANGER;
    public $postMFASend_result_success = Authorize::RESULT_SUCCESS;
    public function postMFASend()
    {
        $user = Users::getSingleStatic([
            'where' => [
                'um_user_tenant_id' => \Tenant::id(),
                'um_user_id' => $this->values['bearer_token_decoded']['data']['uid'],
            ],
            'columns' => [
                'id' => 'um_user_id',
                'email' => 'um_user_email',
                'email2' => 'um_user_email2',
                'phone' => 'um_user_phone',
                'phone2' => 'um_user_phone2',
                'cell' => 'um_user_cell',
            ]
        ]);
        if ($this->values['um_mfatype_code'] == 'TOTP_AUTHENTICATOR') {
            $result = Users::collectionStatic()->merge([
                'um_user_tenant_id' => \Tenant::id(),
                'um_user_id' => $this->values['bearer_token_decoded']['data']['uid'],
                'um_user_um_mfatype_code' => $this->values['um_mfatype_code'],
            ], [
                'skip_optimistic_lock' => true,
            ]);
        } else {
            $all_options = (new UserMFAOptions())->generateUserOptions([
                'user_data' => $user,
            ]);
            $mfa_code = rand(100000, 999999) . '';
            $message = loc('NF.Form.YourVerificationCodeIsCode', 'Your verification code is: {mfa_code}', ['mfa_code' => '<b>' . $mfa_code . '</b>']);
            $occasion = loc('NF.Form.VerificationCodeEnclosed', 'Verification code enclosed');
            $result = Users::collectionStatic()->merge([
                'um_user_tenant_id' => \Tenant::id(),
                'um_user_id' => $this->values['bearer_token_decoded']['data']['uid'],
                'um_user_um_mfatype_code' => $this->values['um_mfatype_code'],
                'um_user_last_mfa_code' => $mfa_code,
            ], [
                'skip_optimistic_lock' => true,
            ]);
            if ($result['success']) {
                $value = $all_options[$this->values['um_mfatype_code']]['user_value'];
                if (str_starts_with($this->values['um_mfatype_code'], 'EMAIL_')) {
                    Notifications::sendMFASimpleEmail($this->values['bearer_token_decoded']['data']['uid'], $value, $message, $occasion);
                } elseif (str_starts_with($this->values['um_mfatype_code'], 'SMS_')) {
                    $value = Phone::plainNumber($value) . '';
                    Notifications::sendMFAToSMS($value, $message, $occasion);
                }
            }
        }
        return $this->finish(HTTPConstants::Status200OK, [
            'success' => true,
            'error' => [],
        ]);
    }

    /**
     * MFA Validate
     */
    public $postMFAValidate_name = 'MFA Validate';
    public $postMFAValidate_description = 'Use this API to validate MFA code.';
    public $postMFAValidate_columns = [
        'um_mfatype_code' => ['required' => true, 'name' => 'Type Code', 'domain' => 'group_code'],
        'password' => ['required' => true, 'domain' => 'password_input', 'name' => 'Password'],
        'bearer_token' => ['required' => true, 'domain' => 'token', 'name' => 'Bearer Token', 'loc' => 'NF.Form.BearerToken', 'from_application' => 'flag.global.__bearer_token'],
    ];
    public $postMFAValidate_result_danger = \Validator::RESULT_DANGER;
    public $postMFAValidate_result_success = Authorize::RESULT_SUCCESS;
    public function postMFAValidate()
    {
        $user = Users::getSingleStatic([
            'where' => [
                'um_user_tenant_id' => \Tenant::id(),
                'um_user_id' => $this->values['bearer_token_decoded']['data']['uid'],
            ],
            'columns' => ['um_user_last_mfa_code', 'um_user_um_mfatype_code', 'um_user_totp_encrypted']
        ]);
        if ($user['um_user_um_mfatype_code'] == 'TOTP_AUTHENTICATOR') {
            // decrypt from db
            $crypt3 = new \Crypt();
            $secret = $crypt3->decrypt($user['um_user_totp_encrypted']);
            // validate TOTP
            $crypt2 = new \Crypt('totp');
            $result = $crypt2->totpSetSettings($secret, 6, 30)->totpValidate($this->values['password'], 1);
            if (!$result) {
                goto error_label;
            }
            // success with authenticator
            return $this->finish(HTTPConstants::Status200OK, [
                'success' => true,
                'error' => [],
            ]);
        } elseif ($user['um_user_last_mfa_code'] == $this->values['password']) {
            $result = Users::collectionStatic()->merge([
                'um_user_tenant_id' => \Tenant::id(),
                'um_user_id' => \User::id(),
                'um_user_last_mfa_code' => null,
            ], [
                'skip_optimistic_lock' => true,
            ]);
            return $this->finish(HTTPConstants::Status200OK, [
                'success' => true,
                'error' => [],
            ]);
        }
error_label:
        return $this->finish(HTTPConstants::Status500InternalServerError, [
            'success' => false,
            'error' => [loc('NF.Form.InvalidMFACode', 'Invalid MFA code!')],
        ]);
    }
}
