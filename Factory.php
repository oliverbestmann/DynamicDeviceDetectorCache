<?php

namespace Piwik\Plugins\DynamicDeviceDetectorCache;

use DeviceDetector\DeviceDetector;
use Piwik\Cache;
use Piwik\Config;
use Piwik\DeviceDetector\DeviceDetectorFactory;

/**
 * Detects a device once and keeps the result in Matomo's cache, for every user agent it sees.
 */
class Factory extends DeviceDetectorFactory
{
    public const CONFIG_SECTION = 'DynamicDeviceDetectorCache';
    public const CONFIG_TTL = 'cache_ttl_in_seconds';
    public const DEFAULT_TTL = 86400;

    protected function getDeviceDetectionInfo($userAgent, array $clientHints = [])
    {
        $cache = Cache::getLazyCache();
        $cacheKey = self::getCacheKey($userAgent, $clientHints);

        $values = $cache->fetch($cacheKey);
        if (is_array($values) && isset($values['os'])) {
            return new CachedDeviceDetector($userAgent, $clientHints, $values);
        }

        $deviceDetector = parent::getDeviceDetectionInfo($userAgent, $clientHints);

        $cache->save($cacheKey, [
            'bot' => $deviceDetector->getBot(),
            'brand' => $deviceDetector->getBrandName(),
            'client' => $deviceDetector->getClient(),
            'device' => $deviceDetector->getDevice(),
            'model' => $deviceDetector->getModel(),
            'os' => $deviceDetector->getOs(),
        ], self::getTtl());

        return $deviceDetector;
    }

    /**
     * The version of the detector is part of the key, so an update of it is not answered from
     * what the version before detected.
     */
    public static function getCacheKey(string $userAgent, array $clientHints = []): string
    {
        return 'DynamicDeviceDetectorCache.' . sha1(DeviceDetector::VERSION . self::getNormalizedUserAgent($userAgent, $clientHints));
    }

    public static function getTtl(): int
    {
        $settings = Config::getInstance()->{self::CONFIG_SECTION};
        $ttl = (int) ($settings[self::CONFIG_TTL] ?? 0);

        return $ttl > 0 ? $ttl : self::DEFAULT_TTL;
    }
}
