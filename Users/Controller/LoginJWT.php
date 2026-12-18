<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Users\Users\Controller;

use Object\Controller;
use Numbers\Users\Users\Model\User\Authorize;

class LoginJWT extends Controller
{
    /**
     * Endpoint
     *
     * /Numbers/Users/Users/Controller/LoginJWT?token_jwt=[?]&url=/Numbers/Integrations/FinancialServices/Plaid/Controller/Connect
     * @var string
     */
    public const NF_ENDPOINT = '/Numbers/Users/Users/Controller/LoginJWT?token_jwt=[?]&url=[?]';

    public function actionIndex()
    {
        $input = \Request::input();
        $crypt = new \Crypt('jwt');
        $decoded = $crypt->jwtVerifyStandalone($input['token_jwt'], ['auth']);
        // if previous user session is preset we logout
        if (\User::authorized()) {
            Authorize::signOut();
        }
        // and we sign in
        $authorize = Authorize::authorizeWithUserId($decoded['data']['uid'], false, [
            'as_bearer' => true,
        ]);
        if ($authorize['success']) {
            if (empty($input['url'])) {
                $input['url'] = \Application::get('flag.global.default_postlogin_page');
            }
            \Request::redirect($input['url']);
        } else {
            $login_url = \Application::get('flag.global.default_login_page');
            $params = [];
            $params['__message'] = loc('NF.Message.CouldNotSignInUser', 'Could not sign in user!');
            \Request::redirect($login_url . '?' . http_build_query2($params));
        }
    }
}
