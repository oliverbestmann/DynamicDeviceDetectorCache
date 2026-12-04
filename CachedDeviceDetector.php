<?php

namespace Piwik\Plugins\DynamicDeviceDetectorCache;

use DeviceDetector\ClientHints;
use DeviceDetector\DeviceDetector;

/**
 * A device detector that answers from values detected before, without parsing.
 */
class CachedDeviceDetector extends DeviceDetector
{
    public function __construct(string $userAgent, array $clientHints, array $values)
    {
        parent::__construct($userAgent, $clientHints ? ClientHints::factory($clientHints) : null);

        $this->bot = $values['bot'] ?? null;
        $this->brand = $values['brand'] ?? '';
        $this->client = $values['client'] ?? null;
        $this->device = $values['device'] ?? null;
        $this->model = $values['model'] ?? '';
        $this->os = $values['os'] ?? null;
    }
}
