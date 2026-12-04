# Changelog

## Unreleased

### Changed

- An entry is kept for one day by default, instead of five minutes. The five minutes that earlier versions wrote to the config file on install are removed on update; a lifetime set to another value is kept.
- The cache holds plain values instead of a serialized object, so nothing from the cache is turned into an object.
- Entries are not used after an update of the device detector, instead of after an update of Matomo.
- Installing and uninstalling the plugin no longer write to the config file.

## [5.0.0]

### Changed

- Works with Matomo 5.

## [1.0.4]

### Changed

- The description of the plugin is read from the README.

## [1.0.0]

### Added

- Device detection results are cached in Redis.
