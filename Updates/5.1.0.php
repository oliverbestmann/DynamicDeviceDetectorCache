<?php

namespace Piwik\Plugins\DynamicDeviceDetectorCache;

use Piwik\Config;
use Piwik\Updater;
use Piwik\Updates as PiwikUpdates;

/**
 * Removes the lifetime that installing the plugin wrote to the config file, so that the
 * default applies. A lifetime that was set to another value is kept.
 */
class Updates_5_1_0 extends PiwikUpdates
{
    private const WRITTEN_ON_INSTALL = 300;

    public function doUpdate(Updater $updater)
    {
        $config = Config::getInstance();
        $settings = $config->{Factory::CONFIG_SECTION};

        if ((int) ($settings[Factory::CONFIG_TTL] ?? 0) !== self::WRITTEN_ON_INSTALL) {
            return;
        }

        unset($settings[Factory::CONFIG_TTL]);
        $config->{Factory::CONFIG_SECTION} = $settings;

        try {
            $config->forceSave();
        } catch (\Exception $e) {
            // A config file that cannot be written keeps the lifetime it has.
        }
    }
}
