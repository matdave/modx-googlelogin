<?php

$_lang['googlelogin'] = 'Google Login';
$_lang['googlelogin.desc'] = 'Google Login for MODX Revolution';

$_lang['googlelogin.glog_success'] = '<p class="is-success">Successfully logged in with Google</p>';
$_lang['googlelogin.glog_fail'] = '<p class="is-error">Error logging in with Google</p>';
$_lang['googlelogin.glog_signup'] = '<p class="is-success">You have signed up and a manager will review your access.</p>';
$_lang['googlelogin.login_with_google'] = 'Login with Google';
$_lang['googlelogin.connect_google'] = 'Connect Google Account';
$_lang['googlelogin.disconnect_google'] = 'Disconnect Google Account';
$_lang['googlelogin.disable_regular_login'] = 'Regular login is disabled';
$_lang['googlelogin.disable_regular_login_warning'] = '<h2 class="warning">Warning</h2><p>Regular login is disabled. <a href="[[+link]]">Please connect your account on your profile page.</a></p>';

$_lang['googlelogin.samesite_login_warning'] = '<p class="is-error">Google Login is not able to complete logins: the <strong>session_cookie_samesite</strong> system setting is set to <strong>Strict</strong>. An administrator must set it to <strong>Lax</strong> in System Settings.</p>';
$_lang['googlelogin.samesite_warning'] = '<h2 class="warning">Warning</h2><p>The <strong>session_cookie_samesite</strong> system setting is set to <strong>Strict</strong>. Browsers will not send the session cookie on the cross-site redirect back from Google, so logging in with Google will fail. <a href="[[+link]]">Set session_cookie_samesite to Lax now</a>.</p>';
$_lang['googlelogin.samesite_warning_nofix'] = '<h2 class="warning">Warning</h2><p>The <strong>session_cookie_samesite</strong> system setting is set to <strong>Strict</strong>. Browsers will not send the session cookie on the cross-site redirect back from Google, so logging in with Google will fail. An administrator with System Settings access must set it to <strong>Lax</strong>.</p>';

$_lang['googlelogin.email.subject'] = 'New manager signed up with Google';
$_lang['googlelogin.email.body'] = 'New manager signed up on [[+site_name]] with Google: [[+email]]';

$_lang['setting_googlelogin.client_id'] = 'Client ID';
$_lang['setting_googlelogin.client_id_desc'] = 'Client ID for Oauth2 from your Google Developer Console';
$_lang['setting_googlelogin.client_secret'] = 'Client Secret';
$_lang['setting_googlelogin.client_secret_desc'] = 'Client Secret for Oauth2 from your Google Developer Console';
$_lang['setting_googlelogin.allow_signup'] = 'Allow new signups';
$_lang['setting_googlelogin.allow_signup_desc'] = 'Allow new managers to signup with Google. (Warning: this will allow anyone with a Google account to sign up. Use with caution.)';
$_lang['setting_googlelogin.allow_signup_domains'] = 'Domain restrictions';
$_lang['setting_googlelogin.allow_signup_domains_desc'] = 'Domain restrictions for new signups. Comma separated list of domains.';
$_lang['setting_googlelogin.allow_signup_active'] = 'Default active';
$_lang['setting_googlelogin.allow_signup_active_desc'] = 'Default active state for new signups.';
$_lang['setting_googlelogin.allow_signup_notify'] = 'Notify email(s)';
$_lang['setting_googlelogin.allow_signup_notify_desc'] = 'Emails to notify of new signups. Comma separated list of emails.';
$_lang['setting_googlelogin.allow_match_by_email'] = 'Email matching';
$_lang['setting_googlelogin.allow_match_by_email_desc'] = 'Allow matching existing users by email address.';
$_lang['setting_googlelogin.default_group'] = 'Default group';
$_lang['setting_googlelogin.default_group_desc'] = 'Default group for new signups.';
$_lang['setting_googlelogin.default_role'] = 'Default Role';
$_lang['setting_googlelogin.default_role_desc'] = 'Default Role for new signups.';
$_lang['setting_googlelogin.disable_regular_login'] = 'Disable regular login';
$_lang['setting_googlelogin.disable_regular_login_desc'] = 'Disable the regular login form options. (Warning: this will disable the regular login form for all users.)';

