<?php

namespace Piwik\Plugins\DynamicDeviceDetectorCache\tests\Integration;

use Piwik\Cache;
use Piwik\Config;
use Piwik\Container\StaticContainer;
use Piwik\DeviceDetector\DeviceDetectorFactory;
use Piwik\Plugins\DynamicDeviceDetectorCache\CachedDeviceDetector;
use Piwik\Plugins\DynamicDeviceDetectorCache\Factory;
use Piwik\Tests\Framework\TestCase\IntegrationTestCase;

/**
 * @group DynamicDeviceDetectorCache
 * @group Plugins
 */
class FactoryTest extends IntegrationTestCase
{
    private const FIREFOX = 'Mozilla/5.0 (X11; Linux x86_64; rv:128.0) Gecko/20100101 Firefox/128.0';
    private const IPHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1';

    public function setUp(): void
    {
        parent::setUp();

        Cache::getLazyCache()->flushAll();
        DeviceDetectorFactory::clearInstancesCache();
    }

    public function testMatomoUsesTheFactoryOfThePlugin()
    {
        $this->assertInstanceOf(Factory::class, StaticContainer::get(DeviceDetectorFactory::class));
    }

    public function testAUserAgentIsDetectedOnceAndThenAnsweredFromTheCache()
    {
        $first = (new Factory())->makeInstance(self::FIREFOX);
        DeviceDetectorFactory::clearInstancesCache();
        $second = (new Factory())->makeInstance(self::FIREFOX);

        $this->assertNotInstanceOf(CachedDeviceDetector::class, $first);
        $this->assertInstanceOf(CachedDeviceDetector::class, $second);
        $this->assertSame('Firefox', $second->getClient('name'));
        $this->assertSame($first->getClient(), $second->getClient());
        $this->assertSame($first->getOs(), $second->getOs());
        $this->assertSame($first->getDevice(), $second->getDevice());
        $this->assertSame($first->getBrandName(), $second->getBrandName());
        $this->assertSame($first->getModel(), $second->getModel());
        $this->assertSame($first->isBot(), $second->isBot());
    }

    public function testEachUserAgentHasItsOwnEntry()
    {
        (new Factory())->makeInstance(self::FIREFOX);
        DeviceDetectorFactory::clearInstancesCache();
        $phone = (new Factory())->makeInstance(self::IPHONE);

        $this->assertNotInstanceOf(CachedDeviceDetector::class, $phone);
        $this->assertSame('Apple', $phone->getBrandName());
    }

    public function testClientHintsAreDetectedApartFromTheUserAgentAlone()
    {
        $hints = ['HTTP_SEC_CH_UA_PLATFORM' => '"Windows"', 'HTTP_SEC_CH_UA_PLATFORM_VERSION' => '"14.0.0"'];

        (new Factory())->makeInstance(self::FIREFOX);
        DeviceDetectorFactory::clearInstancesCache();
        $withHints = (new Factory())->makeInstance(self::FIREFOX, $hints);

        $this->assertNotInstanceOf(CachedDeviceDetector::class, $withHints);
        $this->assertNotSame(Factory::getCacheKey(self::FIREFOX), Factory::getCacheKey(self::FIREFOX, $hints));
    }

    public function testAnEntryThatIsNotAResultIsDetectedAgain()
    {
        Cache::getLazyCache()->save(Factory::getCacheKey(self::FIREFOX), 'not a result', 60);

        $detector = (new Factory())->makeInstance(self::FIREFOX);

        $this->assertNotInstanceOf(CachedDeviceDetector::class, $detector);
        $this->assertSame('Firefox', $detector->getClient('name'));
    }

    public function testLifetimeIsADayUnlessTheConfigSetsAnother()
    {
        $this->assertSame(86400, Factory::getTtl());

        Config::getInstance()->DynamicDeviceDetectorCache = ['cache_ttl_in_seconds' => 3600];
        $this->assertSame(3600, Factory::getTtl());

        Config::getInstance()->DynamicDeviceDetectorCache = ['cache_ttl_in_seconds' => 0];
        $this->assertSame(86400, Factory::getTtl());
    }
}
