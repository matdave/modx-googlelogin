<?php

use MODX\Revolution\modSystemSetting;
use xPDO\xPDO;
use xPDO\Transport\xPDOTransport;

$success = false;

switch ($options[xPDOTransport::PACKAGE_ACTION]) {
    case xPDOTransport::ACTION_INSTALL:
    case xPDOTransport::ACTION_UPGRADE:
        $modx = $transport->xpdo;

        if (!empty($options['fix_samesite'])) {
            $setting = $modx->getObject(modSystemSetting::class, ['key' => 'session_cookie_samesite']);
            if ($setting) {
                $setting->set('value', 'Lax');
                $setting->save();
                $modx->reloadConfig();
                $modx->log(xPDO::LOG_LEVEL_INFO, '[Google Login] session_cookie_samesite was set to Lax.');
            } else {
                $modx->log(xPDO::LOG_LEVEL_ERROR, '[Google Login] Could not find the session_cookie_samesite system setting. Please change it manually in System Settings.');
            }
        } else {
            $samesite = (string) $modx->getOption('session_cookie_samesite', null, '');
            if (strtolower($samesite) === 'strict') {
                $modx->log(xPDO::LOG_LEVEL_WARN, '[Google Login] session_cookie_samesite remains Strict. Logging in with Google will fail until it is set to Lax in System Settings.');
            }
        }

        $success = true;
        break;
    case xPDOTransport::ACTION_UNINSTALL:
        $success = true;
        break;
}

return $success;
