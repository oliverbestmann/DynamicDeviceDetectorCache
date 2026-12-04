# DynamicDeviceDetectorCache Plugin for Matomo

[![PHPCS check](https://github.com/Digitalist-Open-Cloud/MatomoPlugin-DynamicDeviceDetectorCache/actions/workflows/phpcs.yaml/badge.svg)](https://github.com/Digitalist-Open-Cloud/MatomoPlugin-DynamicDeviceDetectorCache/actions/workflows/phpcs.yaml)
[![Semgrep OSS scan](https://github.com/Digitalist-Open-Cloud/MatomoPlugin-DynamicDeviceDetectorCache/actions/workflows/semgrep.yaml/badge.svg)](https://github.com/Digitalist-Open-Cloud/MatomoPlugin-DynamicDeviceDetectorCache/actions/workflows/semgrep.yaml)
[![Test plugin with Matomo](https://github.com/Digitalist-Open-Cloud/MatomoPlugin-DynamicDeviceDetectorCache/actions/workflows/matomo.yaml/badge.svg)](https://github.com/Digitalist-Open-Cloud/MatomoPlugin-DynamicDeviceDetectorCache/actions/workflows/matomo.yaml)
[![PHPStan check](https://github.com/Digitalist-Open-Cloud/MatomoPlugin-DynamicDeviceDetectorCache/actions/workflows/phpstan.yaml/badge.svg)](https://github.com/Digitalist-Open-Cloud/MatomoPlugin-DynamicDeviceDetectorCache/actions/workflows/phpstan.yaml)

## Description

Makes tracking faster by detecting each device, operating system, bot and browser once, and
answering from a cache after that.

Matomo runs thousands of regular expressions for each tracking request to find out which
browser, device and operating system a user agent is. With this plugin the result is kept in
Matomo's cache the first time a user agent is seen, and read from there until it expires.

Unlike the `DeviceDetectorCache` plugin, nothing is learned from an access log and no command
has to run: every user agent is cached, as it comes in. Use one of the two plugins, not both.

## Setup

The plugin stores its entries in Matomo's cache, so that cache has to be one that all web
servers share. Set it to Redis or Valkey in `config/config.ini.php`:

```ini
[Cache]
backend = chained

[ChainedCache]
backends[] = array
backends[] = redis

[RedisCache]
host = "<host>"
port = 6379
database = 14
```

Use a database of its own: clearing Matomo's cache empties it. With QueuedTracking, do not use
the database of the queue.

Then activate the plugin:

```sh
./console plugin:activate DynamicDeviceDetectorCache
```

Nothing is kept between requests while Matomo's development mode is on, because Matomo then
caches in memory only.

## Configuration

```ini
[DynamicDeviceDetectorCache]
; Seconds an entry is kept. Default: one day.
cache_ttl_in_seconds = 86400
```

An entry is small, but there is one for each user agent, and bots send many different ones.
Give Redis or Valkey a memory limit and an eviction policy such as `allkeys-lru`, so the
entries used least are dropped first.

Entries are not used after an update of Matomo's device detector, so new detections apply at
once.

## Credits

- [Oliver Bestmann](https://github.com/oliverbestmann/DynamicDeviceDetectorCache), who wrote the plugin
- [DeviceDetectorCache plugin](https://github.com/matomo-org/plugin-DeviceDetectorCache)
- [Device Detector library](https://github.com/matomo-org/device-detector/)

## License

GPL v3 or later, see [LICENSE.md](LICENSE.md).
