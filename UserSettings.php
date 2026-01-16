<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\DefaultViewSettings;

use Piwik\Piwik;
use Piwik\Plugins\SegmentEditor\API as SegmentEditorAPI;
use Piwik\Settings\FieldConfig;
use Piwik\Settings\Plugin\UserSettings as BaseUserSettings;

class UserSettings extends BaseUserSettings
{
    /** @var \Piwik\Settings\Plugin\UserSetting */
    public $defaultSegment;

    protected function init()
    {
        $this->defaultSegment = $this->createDefaultSegmentSetting();
    }

    private function createDefaultSegmentSetting()
    {
        return $this->makeSetting('defaultSegment', '', FieldConfig::TYPE_STRING, function (FieldConfig $field) {
            $field->title = Piwik::translate('DefaultViewSettings_DefaultSegment');
            $field->description = Piwik::translate('DefaultViewSettings_Description');
            $field->uiControl = FieldConfig::UI_CONTROL_SINGLE_SELECT;
            $field->availableValues = $this->getAvailableSegments();
        });
    }

    private function getAvailableSegments()
    {
        $options = ['' => Piwik::translate('SegmentEditor_DefaultAllVisits')];

        try {
            // Get all segments available to the user (across all sites)
            $segments = SegmentEditorAPI::getInstance()->getAll();

            foreach ($segments as $segment) {
                $options[$segment['definition']] = $segment['name'];
            }
        } catch (\Exception $e) {
            // If we can't get segments, just return the empty option
        }

        return $options;
    }
}
