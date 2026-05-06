<?php

/**
 * Solution for the Miniorange IDP redirection
 * Gets mo_saml configuration and redirect to IDP if user is not logged
 * Miniorange plugin is still mandatory - this code only replaces one function of the pro version -
 * @see https://intranet.chrc.qld.gov.au/wp-admin/admin.php?page=mo_saml_settings for IDP configuration
 * @return redirect
 */

function redirect_to_microsoft_idp()
{
    if (!is_user_logged_in()) {
        if (Utilities::mo_saml_is_sp_configured()) {
            $sendRelayState = saml_get_current_page_url();
            $sendRelayState = urlencode($sendRelayState);
            $sp_base_url = get_option('mo_saml_sp_base_url');

            if (empty($sp_base_url)) {
                $sp_base_url = site_url();
            }

            $ssoUrl = htmlspecialchars_decode(get_option("saml_login_url"));
            $acsUrl = site_url() . "/";
            $issuer = site_url() . '/wp-content/plugins/miniorange-saml-20-single-sign-on/';
            $sp_entity_id = get_option('mo_saml_sp_entity_id');
            if (empty($sp_entity_id)) {
                $sp_entity_id = $sp_base_url . '/wp-content/plugins/miniorange-saml-20-single-sign-on/';
            }

            $log_message =  [
                'ssoUrl' => $ssoUrl,
                'acsUrl' =>  $acsUrl,
                'sp_entity_id' => $sp_entity_id,
                'sendRelayState' => $sendRelayState
            ];
            MoSAMLLogger::add_log(mo_saml_error_log::showMessage('LOGIN_WIDGET_AUTHN_REQUEST', $log_message), MoSAMLLogger::DEBUG);
            $samlRequest = Utilities::createAuthnRequest($acsUrl, $sp_entity_id);

            MoSAMLLogger::add_log(mo_saml_error_log::showMessage('LOGIN_WIDGET_SAML_REQUEST', array('samlRequest' => $samlRequest)), MoSAMLLogger::DEBUG);

            $redirect = $ssoUrl;

            if (strpos($ssoUrl, '?') !== false) {
                $redirect .= '&';
            } else {
                $redirect .= '?';
            }
            $redirect .= 'SAMLRequest=' . $samlRequest . '&RelayState=' . $sendRelayState;

            MoSAMLLogger::add_log(mo_saml_error_log::showMessage('LOGIN_WIDGET_RELAYSTATE_SENT', array('redirect' => $redirect)), MoSAMLLogger::DEBUG);

            header('Location: ' . $redirect);
            exit();
        }
    }
}
add_action('template_redirect', 'redirect_to_microsoft_idp');
