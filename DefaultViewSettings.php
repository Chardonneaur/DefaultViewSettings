<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\DefaultViewSettings;

use Piwik\Piwik;
use Piwik\Plugin;

class DefaultViewSettings extends Plugin
{
    public function registerEvents()
    {
        return [
            'Template.jsGlobalVariables'             => 'addJsGlobalVariables',
            'AssetManager.getJavaScriptFiles'        => 'getJsFiles',
            'Translate.getClientSideTranslationKeys' => 'getClientSideTranslationKeys',
        ];
    }

    public function addJsGlobalVariables(&$out)
    {
        if (Piwik::isUserIsAnonymous()) {
            return;
        }

        try {
            $userSettings = new UserSettings();
            $defaultSegment = $userSettings->defaultSegment->getValue();

            if ($defaultSegment) {
                $defaultSegment = json_encode($defaultSegment);
                $out .= "    piwik.defaultSegment = $defaultSegment;\n";
            } else {
                $out .= "    piwik.defaultSegment = '';\n";
            }
        } catch (\Exception $e) {
            $out .= "    piwik.defaultSegment = '';\n";
        }
    }

    public function getJsFiles(&$jsFiles)
    {
        $jsFiles[] = 'plugins/DefaultViewSettings/javascripts/defaultSegmentApplier.js';
    }

    public function getClientSideTranslationKeys(&$translationKeys)
    {
        $translationKeys[] = 'DefaultViewSettings_DefaultSegment';
        $translationKeys[] = 'DefaultViewSettings_NoDefaultSegment';
    }
}
