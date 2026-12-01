# ZxingBundle

[![CI](https://github.com/james2001/zxingbundle/actions/workflows/ci.yml/badge.svg?branch=1.x)](https://github.com/james2001/zxingbundle/actions/workflows/ci.yml)
[![Latest Stable Version](https://img.shields.io/packagist/v/james2001/zxing-bundle)](https://packagist.org/packages/james2001/zxing-bundle)
[![Total Downloads](https://img.shields.io/packagist/dt/james2001/zxing-bundle)](https://packagist.org/packages/james2001/zxing-bundle)
[![License](https://img.shields.io/packagist/l/james2001/zxing-bundle)](LICENSE)

Symfony bundle to read QR codes and barcodes from images, with the
[james2001/zxing](https://github.com/james2001/zxing) library (a PHP wrapper around
the Java [ZXing](https://github.com/zxing/zxing) reader).

## Which version should I use?

| Bundle  | Branch | PHP         | Symfony       | Library                  |
|---------|--------|-------------|---------------|--------------------------|
| 3.x     | `3.x`  | 8.1+        | 6.4, 7.x, 8.x | `james2001/zxing` 2.x    |
| 2.x     | `2.x`  | 7.2.5 – 8.x | 4.4, 5.4      | `james2001/zxing` 1.x/2.x|
| **1.x** | `1.x`  | 5.4 – 7.4   | 2.3 – 3.4     | `james2001/zxing` 1.x    |

`composer require james2001/zxing-bundle` installs the newest version compatible
with your PHP and Symfony versions.

This branch (1.x) is the legacy line for Symfony 2 and 3 applications. It only
receives fixes.

## Requirements

Java must be installed on the server: the `java` command has to be in the `PATH`.

## Security

`james2001/zxing` before 1.1.1 let a crafted image path run shell commands
([GHSA-9wpj-79hw-46mx](https://github.com/james2001/zxing/security/advisories/GHSA-9wpj-79hw-46mx)). Since 1.1.0 this bundle requires a fixed
version: run `composer update james2001/zxing-bundle james2001/zxing`.

## Installation

```bash
composer require james2001/zxing-bundle
```

Enable the bundle in `app/AppKernel.php`:

```php
$bundles = array(
    // ...
    new James2001\Bundle\ZxingBundle\James2001ZxingBundle(),
);
```

## Configuration

The service reads these parameters (all optional), for instance in
`app/config/parameters.yml`:

```yaml
parameters:
    james2001_zxing.key: ''          # only keep codes containing this key (removed from the result)
    james2001_zxing.options: ''      # extra ZXing options, e.g. '--try_harder'
    james2001_zxing.libBinPath: ''   # directory holding core.jar and javase.jar (defaults to the bundled ones)
```

`james2001_zxing.options` is passed to the command line as is: never fill it with
user input.

## Usage

```php
$zxing = $this->get('james2001.zxing');

$first = $zxing->findFirst('/path/image.jpg');  // string, or false if nothing is found
$all = $zxing->findMulti('/path/image.jpg');    // array of strings, or false
```

The service is also available for autowiring (Symfony 3.3+) as `James2001\Zxing`.

## Tests

```bash
composer install
vendor/bin/phpunit
```

## License

MIT, see [LICENSE](LICENSE).
