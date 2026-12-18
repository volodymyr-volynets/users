<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Helper\User;

use Numbers\Users\Users\Helper\Notification\Sender;
use Numbers\Users\Users\Model\User\Logins;
use Numbers\Users\Users\Helper\Notification\SMSSender;

class Notifications
{
    /**
     * Send password change email
     *
     * @param int $user_id
     */
    public static function sendPasswordChangeEmail(int $user_id, string $sm_notification_code = 'UM::EMAIL_PASSWORD_CHANGED')
    {
        return Sender::notifySingleUser($sm_notification_code, $user_id, '', [
            'replace' => [
                'body' => [
                    '[Name]' => null,
                    '[Email]' => null,
                    '[Password_Reset_Url]' => \Request::host() . 'Numbers/Users/Users/Controller/Password/Reset'
                ]
            ]
        ]);
    }

    /**
     * Send password reset email
     *
     * @param int $um_user_id
     * @param string $sm_notification_code
     */
    public static function sendPasswordResetEmail(int $um_user_id, string $sm_notification_code = 'UM::EMAIL_RESET_PASSWORD')
    {
        return Sender::notifySingleUser($sm_notification_code, $um_user_id, '', [
            'form' => [
                'input' => [
                    'um_user_id' => $um_user_id
                ]
            ]
        ]);
    }

    /**
     * Send new IP login email
     *
     * @param int $um_usrlogin_id
     */
    public static function sendNewIPLoginEmail(int $um_usrlogin_id)
    {
        $login = Logins::getStatic([
            'where' => [
                'um_usrlogin_tenant_id' => \Tenant::id(),
                'um_usrlogin_id' => $um_usrlogin_id,
            ],
            'pk' => null,
            'single_row' => true,
        ]);
        $input = $login + ['um_user_id' => $login['um_usrlogin_user_id']];
        return Sender::notifySingleUser('UM::EMAIL_NEW_IP_LOGIN', $login['um_usrlogin_user_id'], '', [
            'form' => [
                'input' => $input
            ]
        ]);
    }

    /**
     * Send registration (simple) email
     *
     * @param int $um_user_id
     * @param string string $um_user_login_password
     * @param string $success_url
     */
    public static function sendRegistrationSimpleEmail(int $um_user_id, string $um_user_login_password, string $success_url = ''): array
    {
        return Sender::notifySingleUser('UM::EMAIL_REGISTRATION_SIMPLE', $um_user_id, '', [
            'form' => [
                'input' => [
                    'um_user_id' => $um_user_id,
                    '__um_user_login_password' => $um_user_login_password,
                    '__success_url' => $success_url,
                ]
            ],
        ]);
    }

    /**
     * Send invite (simple) email
     *
     * @param int $um_user_id
     * @param string $message
     * @param string $occasion
     * @param string $success_url
     * @return array
     */
    public static function sendInviteSimpleEmail(int $um_user_id, string $message, string $occasion, string $success_url): array
    {
        return Sender::notifySingleUser('UM::EMAIL_INVITE_SIMPLE', $um_user_id, '', [
            'form' => [
                'input' => [
                    'um_user_id' => $um_user_id,
                    'message' => $message,
                    'success_url' => $success_url,
                ],
            ],
            'replace' => [
                'subject' => [
                    '[message_type]' => loc('NF.Form.NewInvite', 'New Invite'),
                    '[occasion]' => $occasion,
                ],
            ],
        ]);
    }

    /**
     * Send invite (simple) SMS
     *
     * @param int $um_user_id
     * @param string $message
     * @param string $occasion
     * @param string $success_url
     * @return array
     */
    public static function sendInviteSimpleSMS(int $um_user_id, string $message, string $occasion, string $success_url): array
    {
        return SMSSender::SMSSingleUser('UM::SMS_INVITE_SIMPLE', $um_user_id, null, [
            'form' => [
                'input' => [
                    'um_user_id' => $um_user_id,
                    'message' => $message,
                    'success_url' => $success_url,
                ],
            ],
            'replace' => [
                'subject' => [
                    '[message_type]' => loc('NF.Form.NewInvite', 'New Invite'),
                    '[occasion]' => $occasion,
                ],
            ],
        ]);
    }

    /**
     * Send invite to email
     *
     * @param string $email
     * @param string $message
     * @param string $occasion
     * @param string $success_url
     * @return array
     */
    public static function sendInviteToEmail(string $email, string $message, string $occasion, string $success_url): array
    {
        return Sender::notifySingleUser('UM::EMAIL_INVITE_SIMPLE', 0, $email, [
            'form' => [
                'input' => [
                    'message' => $message,
                    'success_url' => $success_url,
                ],
            ],
            'replace' => [
                'subject' => [
                    '[message_type]' => loc('NF.Form.NewInvite', 'New Invite'),
                    '[occasion]' => $occasion,
                ],
            ],
        ]);
    }

    /**
     * Send invite to SMS
     *
     * @param string $phone
     * @param string $message
     * @param string $occasion
     * @param string $success_url
     * @return array
     */
    public static function sendInviteToSMS(string $phone, string $message, string $occasion, string $success_url): array
    {
        return SMSSender::SMSSingleUser('UM::SMS_INVITE_SIMPLE', 0, $phone, [
            'form' => [
                'input' => [
                    'message' => $message,
                    'success_url' => $success_url,
                ],
            ],
            'replace' => [
                'subject' => [
                    '[message_type]' => loc('NF.Form.NewInvite', 'New Invite'),
                    '[occasion]' => $occasion,
                ],
            ],
        ]);
    }

    /**
     * Send register to SMS
     *
     * @param string $phone
     * @param string $message
     * @param string $success_url
     * @return array
     */
    public static function sendRegistrationToSMS(string $phone, string $message, string $success_url): array
    {
        return SMSSender::SMSSingleUser('UM::SMS_REGISTRATION_SIMPLE', 0, $phone, [
            'form' => [
                'input' => [
                    'message' => $message,
                    'success_url' => $success_url,
                ],
            ],
        ]);
    }

    /**
     * Send MFA (simple) email
     *
     * @param int $um_user_id
     * @param string $message
     * @param string $email
     * @param string $occasion
     * @return array
     */
    public static function sendMFASimpleEmail(int $um_user_id, string $email, string $message, string $occasion): array
    {
        return Sender::notifySingleUser('UM::EMAIL_MFA_SIMPLE', 0, $email, [
            'form' => [
                'input' => [
                    'um_user_id' => $um_user_id,
                    'message' => $message,
                ],
            ],
            'replace' => [
                'subject' => [
                    '[tenant_name]' => \Application::get('application.structure.settings.tenant.name') ?? 'System',
                    '[message_type]' => loc('NF.Form.2StepVerification', '2 - Step Verification'),
                    '[occasion]' => $occasion,
                ],
            ],
        ]);
    }

    /**
     * Send MFA to SMS
     *
     * @param string $phone
     * @param string $message
     * @param string $occasion
     * @return array
     */
    public static function sendMFAToSMS(string $phone, string $message, string $occasion): array
    {
        return SMSSender::SMSSingleUser('UM::SMS_MFA_SIMPLE', 0, $phone, [
            'form' => [
                'input' => [
                    'message' => $message,
                ],
            ],
            'replace' => [
                'subject' => [
                    '[message_type]' => loc('NF.Form.2StepVerification', '2 - Step Verification'),
                    '[occasion]' => $occasion,
                ],
            ],
        ]);
    }
}
