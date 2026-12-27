# Infrangible Page Cache Extended

Keeps separate versions of the pages in the full page cache of Magento, depending on rules for URL parameters, headers,
cookies, server values or environment variables.

The module only separates the versions. Showing different content in them is up to the theme or other modules.

## Configuration

Stores > Configuration > Infrangible Solutions > Page Cache Extended > Settings > **Checks**. The rules can be different
for each website and store view. Each rule has these fields:

- **Type** and **Name**: the value to check, for example the parameter `campaign`.
- **Pattern**: a regular expression without delimiters, for example `^summer$`. A missing value counts as empty. Invalid
  patterns are refused when saving.
- **FPC Name** and **FPC Value**: the marker that is set if the value matches. Visitors with the same markers share
  their versions of the pages.
- **Collect**: with "Yes", the marker is remembered for the following pages of the visitor. With "No", it only applies
  as long as the rule matches.

Flush the cache after changing the rules.

## Good to know

- The rules apply to the built-in cache of Magento, not to Varnish.
- The markers are stored in the cookie `mage_fpc_extended`, which lasts as long as the session cookie. Visitors can
  change it, so do not use the markers to protect content. Markers that no rule can set are ignored.
- Visitors without markers share the normal version of a page.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-page-cache-extended
bin/magento module:enable Infrangible_PageCacheExtended
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Page Cache Extended is licensed under the MIT License - see the LICENSE file for details.
