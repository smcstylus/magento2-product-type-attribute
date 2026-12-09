# Changelog

All notable changes to this module are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.1.8] - 2026-12-09

### Changed

- Author identity and contact details (name Mihai-Călin SIMION, smcstylus@gmail.com, www.smcstylus.com); single author.

## [1.1.7] - 2026-11-01

### Fixed

- Uninstalling no longer deletes a `product_type` attribute the module did not create. The patch now records the id of the attribute it creates and removes only that one; a store's own `product_type` (or one created before 1.1.7) keeps its options and product values.
- The admin Help page (all five languages) says so too; it said uninstalling always deletes the attribute.

## [1.1.6] - 2026-10-19

### Changed

- Requires SMCstylus Main Core 1.8.4 or later: before 1.7.5 Main Core writes no module log in production mode, errors included, and before 1.8.3 the About page links documentation and support to a site that does not exist yet.

## [1.1.5] - 2026-10-19

### Changed

- PHP support is stated as 8.1 – 8.2, the versions Magento 2.4.6 supports; it said 8.3, which needs Magento 2.4.7 or later.

## [1.1.4] - 2026-10-19

### Changed

- The documentation and support links in `composer.json`, the README and the module catalogue point at the GitHub repository: its README and its issues.

## [1.1.3] - 2026-10-19

### Changed

- File headers give the author with email, website and the module's GitHub repository, in one format; the per-file `@version` tags, which no longer matched the module version, and the repeated feature lists are gone.
- The changelog, issues and home page links in `composer.json`, the README and the module catalogue point at the GitHub repository.

## [1.1.2] - 2026-10-18

### Changed

- The setup warnings are written to `var/log/smcstylus_producttypeattribute.log`, through Main Core's logger, instead of Magento's general log.

## [1.1.1] - 2026-10-18

First public release, under the MIT licence. The version continues the module's private
numbering, so an installation already running it upgrades with `setup:upgrade` as usual.
