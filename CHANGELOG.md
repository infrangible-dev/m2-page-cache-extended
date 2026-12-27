# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0.
- Rules of websites and store views apply now. Before, only the default configuration was used, although the rules could
  be changed for each scope.
- `Infrangible\PageCacheExtended\Helper\Data::setData()` is replaced by `sendCookie()`, and `getData()` returns the
  markers after the rules were applied.

### Fixed

- Magento 2.4.7: no page was delivered from the built-in full page cache as soon as the module was installed, even
  without rules.
- Magento 2.4.8 and newer: the rules had no effect.
- A changed cookie or a list in the URL, such as `?campaign[]=x`, could cause an error page.
- An invalid pattern could cause error pages. It is refused now when the rules are saved, and ignored if it was saved
  before.
- Visitors could create any number of versions of a page with changed cookies. Markers that no rule can set are ignored
  now.
- The order in which the markers were set created different versions of a page.
- `composer.json` did not require `psr/log` and the used Magento modules.

### Changed

- Without markers, the key of a page in the cache is the one of Magento, and no cookie is sent.

### Added

- A hint in the configuration.
- Translations into 24 languages and regions.
- Unit tests.
