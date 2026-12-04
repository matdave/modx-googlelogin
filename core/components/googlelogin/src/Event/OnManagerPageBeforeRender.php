<?php

namespace MODX\GoogleLogin\Event;

use MODX\Revolution\modSystemSetting;
use MODX\Revolution\modUser;
use MODX\Revolution\modUserSetting;
use MODX\Revolution\modX;

class OnManagerPageBeforeRender extends Event
{
    public function run()
    {
        // System Wide
        $controller = $this->sp['controller'];
        $action = $controller->config['controller'] ?? null;
        /** @var modUser $user */
        $user = $this->modx->user;
        if (!$user || $user->id === 0) {
            return false;
        }

        $this->checkSessionCookieSamesite($action);

        $userSettings = $user->getSettings();
        $glogId = $userSettings['glog_id'] ?? null;
        $this->modx->controller->addJavascript($this->glog->getOption('jsUrl') . 'googlelogin.js');
        if ($this->glog->getOption('disable_regular_login') && empty($glogId)) {
            $this->modx->controller->addLexiconTopic('googlelogin:default');
            $this->modx->controller->addLastJavascript($this->glog->getOption('jsUrl') . 'warning.helper.js');
        }
        if ($action === 'security/profile') {
            if ($_GET['glog'] === 'disconnect') {
                $glogSetting = $this->modx->getObject(modUserSetting::class, [
                    'key' => 'glog_id',
                    'user' => $user->id,
                ]);
                if ($glogSetting) {
                    $glogSetting->remove();
                }
                $this->modx->sendRedirect($this->modx->getOption('manager_url') . '?a=security/profile');
            }
            $this->modx->controller->addLexiconTopic('googlelogin:default');
            $loginUrl = null;
            $disconnectUrl = null;
            if (empty($glogId)) {
                $this->glog->loadClient();
                if (empty($this->glog->client)) {
                    $this->modx->log(modX::LOG_LEVEL_ERROR, 'GoogleLogin client not loaded');
                    return;
                }
                $loginUrl = $this->glog->client->createAuthUrl();
            } else {
                $disconnectUrl = $this->modx->getOption('manager_url') . '?a=security/profile&glog=disconnect';
            }
            $this->modx->controller->addHtml('<script type="text/javascript">
            Ext.onReady(function() {
                googlelogin.config = ' . $this->modx->toJSON([
                'glogId' => $glogId,
                'loginUrl' => $loginUrl,
                'disconnectUrl' => $disconnectUrl,
            ]) . ';
            });
            </script>');
            $this->modx->controller->addLastJavascript($this->glog->getOption('jsUrl') . 'profile.helper.js');
        }
    }

    /**
     * Warn about session_cookie_samesite=Strict on every manager page and offer
     * a one-click fix (same GET-param pattern as the glog=disconnect handler).
     */
    protected function checkSessionCookieSamesite(?string $action): void
    {
        if (!$this->glog->isSessionCookieStrict()) {
            return;
        }

        $this->modx->controller->addLexiconTopic('googlelogin:default');

        $pageUrl = $this->modx->getOption('manager_url') . '?a=' . ($action ?: 'welcome');

        if (isset($_GET['glog_fix_samesite'])) {
            if ($this->modx->hasPermission('settings')) {
                $setting = $this->modx->getObject(modSystemSetting::class, ['key' => 'session_cookie_samesite']);
                if ($setting) {
                    $setting->set('value', 'Lax');
                    $setting->save();
                    $this->modx->reloadConfig();
                }
            }
            $this->modx->sendRedirect($pageUrl);
        }

        $canFix = $this->modx->hasPermission('settings');
        $lexiconKey = $canFix ? 'googlelogin.samesite_warning' : 'googlelogin.samesite_warning_nofix';
        $warning = $this->modx->lexicon($lexiconKey, ['link' => $pageUrl . '&glog_fix_samesite=1']);

        $html = <<<HTML
<script type="text/javascript">
Ext.onReady(function() {
    var div = Ext.get('modx-panel-holder');
    if (div) {
        Ext.DomHelper.insertBefore(div, '<div class="container modx_error"><div class="error_container">{$warning}</div></div>');
    }
});
</script>
HTML;

        $this->modx->controller->addHtml($html);
    }
}
