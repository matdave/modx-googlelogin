<?php
/**
 * Setup options: check session_cookie_samesite compatibility.
 *
 * SameSite=Strict prevents the session cookie from being sent on the
 * cross-site redirect back from Google, breaking OAuth logins.
 *
 * @package googlelogin
 * @subpackage build
 *
 * @var \MODX\Revolution\modX $modx
 * @var array $options
 */

$strict = strtolower((string) $modx->getOption('session_cookie_samesite', null, '')) === 'strict';

/* Hide the default setup options header */
$output = [];
$output[] = '<style type="text/css">
    #modx-setupoptions-panel { display: none; }
</style>';

if ($strict) {
    $output[] = <<<'HTML'
<h2>Configuration check</h2>
<p>The <strong>session_cookie_samesite</strong> system setting is currently set to <strong>Strict</strong>.
Browsers will not send the session cookie on the cross-site redirect back from Google,
so logging in with Google will fail.</p>
HTML;

    $output[] = '<label for="fix_samesite">'
        . '<input type="checkbox" name="fix_samesite" id="fix_samesite" value="1" checked="checked" /> '
        . 'Fix this automatically (set session_cookie_samesite to Lax)</label>';
} else {
    $output[] = '<p>No configuration issues detected. You can proceed with the installation.</p>';
}

return implode('<br /><br />', $output);
