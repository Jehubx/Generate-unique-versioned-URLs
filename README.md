# iXluda-Tech Asset

**Modern asset version management for PHP 8.x.**

Generate unique versioned URLs for images, stylesheets, JavaScript, and other static assets. Supports multiple versioning strategies including file content hashing, modification timestamps, static version strings, and build manifest files.

## Installation

```bash
composer require ixluda-tech/asset
```

## Quick Start

```php
require __DIR__ . '/vendor/autoload.php';

// Default — content-hash strategy (md5)
<link href="<?= asset('css/style.css') ?>" rel="stylesheet">

// With custom query string
<link href="<?= asset('css/style.css', 'v') ?>" rel="stylesheet">

// Output: css/style.css?v=7ddf32e17a6ac5ce04a8ecbf782ca509
```

## Versioning Strategies

### Hash Strategy (default)
Uses a file's content hash as the version — cache-busting only changes when the file actually changes.

```php
asset('js/app.js');                        // js/app.js?d41d8cd98f00b204e9800998ecf8427e
asset('js/app.js', 'v');                   // js/app.js?v=d41d8cd98f00b204e9800998ecf8427e

// custom algorithm
asset('js/app.js', strategy: 'sha256');    // js/app.js?sha256hash...
asset('js/app.js', strategy: 'sha1');      // js/app.js?sha1hash...

// custom public directory
asset('css/style.css', publicDir: __DIR__ . '/public');
```

### Mtime Strategy
Uses the file's last modification time (Unix timestamp) — lightweight and fast.

```php
asset('css/style.css', strategy: 'mtime');
// css/style.css?1728394921
```

### Static Strategy
Applies a static version string to all assets (the original approach).

```php
asset('css/style.css', 'v1', 'static');
// css/style.css?v1=7ddf32e17a6ac5ce04a8ecbf782ca509
```

### Manifest Strategy
Reads versioned paths from a build manifest (e.g. Vite, Laravel Mix, Webpack).

```php
asset_manifest('js/app.js', __DIR__ . '/public/build/manifest.json');
// js/app-abc123.js
```

**Example `manifest.json`:**
```json
{
    "js/app.js": "js/app-abc123.js",
    "css/style.css": "css/style-456def.css"
}
```

## Asset URL Helper

Generate clean absolute URLs for assets, optionally with a base URL.

```php
asset_url('css/style.css');
// /css/style.css

asset_url('css/style.css', 'https://cdn.example.com');
// https://cdn.example.com/css/style.css
```

## Full Example

```php
<!-- Content hash strategy (default) -->
<link href="<?= asset('css/style.css') ?>" rel="stylesheet">

<!-- Custom query key -->
<link href="<?= asset('js/app.js', 'version') ?>" rel="stylesheet">

<!-- Mtime strategy -->
<script src="<?= asset('js/app.js', strategy: 'mtime') ?>"></script>

<!-- Manifest strategy (production builds) -->
<script src="<?= asset_manifest('js/app.js', 'build/manifest.json') ?>"></script>

<!-- CDN URL helper -->
<img src="<?= asset_url('img/logo.png', 'https://cdn.ixluda.tech') ?>" alt="Logo">
```

## Changelog

### v2.0 — Modern rewrite by iXluda Technologies
- **Namespace change:** `Legato\Framework` → `iXludaTech\Asset`
- **PHP 8.1+ required** with strict typing everywhere
- **New strategies:** `FileHashVersionStrategy`, `FileMtimeVersionStrategy`, `ManifestVersionStrategy`
- **Improved `asset()` helper** with configurable strategy and public directory
- **New helpers:** `asset_manifest()`, `asset_url()`
- **Custom `AssetException`** with descriptive static factories
- **Symfony Asset ^6.4|^7.0 support** (was ^4.1)
- **PSR-4 optimized** autoloading with sorted packages

## License

MIT — © iXluda Technologies
