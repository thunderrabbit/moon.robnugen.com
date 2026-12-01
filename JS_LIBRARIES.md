# JavaScript on this site

The site loads no third-party JavaScript: no CDN script, no import map, no
`import` statement, no npm package, no build step. Every script is the site's
own, served from `wwwroot/js/`.

## Libraries loaded from somewhere else

None.

## The site's own scripts

### `wwwroot/js/send-as-hex.js`

Posts each `input[data-send-as-hex]` field as the hex of its UTF-8 bytes under
`<name>_hex`, so the host's firewall does not refuse a generated password.
PHP reads it with `Input\PasswordField::read()`. Plain JavaScript, no
dependencies, nothing it needs.

- **Version**: none; it is the site's own file, versioned by the site
  (`\Version\Site::SEMVER`, currently 0.15) in its URL.
- **Loaded at**:
  - `templates/layout/base.tpl.php:11`,
    `src="/js/<?= \Version\Site::SEMVER ?>/send-as-hex.js"`
  - `templates/login/index.tpl.php:11`, same `src`
  - `templates/login/register.tpl.php:11`, same `src`
- **How**: a copy in the repo. `wwwroot/js/.htaccess` strips the version
  segment so every version is served the current file.
- **Needs**: nothing.
- **Latest**: not applicable; not a third-party library.

### Inline `<script>` in `templates/admin/migrate_tables.tpl.php:2`

`applyMigration()`: a `fetch()` POST to `/admin/apply_migration.php` for the
migration button, sending the CSRF token in `X-CSRF-Token`. No dependencies.

## Notes for later steps

- There is nothing to upgrade or replace: no library has a version, a CDN
  path or a maintainer to track.
- The `src` URLs carry the semver path segment, so any change to
  `send-as-hex.js` needs `\Version\Site::SEMVER` bumped.
- There is no `package.json` or lockfile. A library added later should be
  named here in the same commit.
