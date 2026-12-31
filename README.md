# PHP JSON Canonicalization

Serialize PHP data as compact, deterministic UTF-8 JSON using the object key ordering defined by the JSON Canonicalization Scheme (JCS). The library also provides a hexadecimal representation of the serialized bytes. See [RFC 8785](https://www.rfc-editor.org/rfc/rfc8785.html) for the specification.

## Installation

The examples below use the `2.x` API. Install the development branch with Composer.

```bash
composer require root23/php-json-canonicalization
```

The runtime requires PHP 8.1 or later and the `mbstring` extension. Use UTF-8 for input strings and as the `mbstring` internal encoding.

## Usage

```php
<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Root23\JsonCanonicalizer\JsonCanonicalizer;

$canonicalizer = new JsonCanonicalizer();
$data = ['b' => 2, 'a' => 1];

echo $canonicalizer->canonicalize($data), PHP_EOL;
echo $canonicalizer->canonicalizeAsHex($data), PHP_EOL;
```

```text
{"a":1,"b":2}
7b 22 61 22 3a 31 2c 22 62 22 3a 32 7d
```

`canonicalize()` returns JSON. `canonicalizeAsHex()` returns the same UTF-8 bytes as lowercase hexadecimal pairs separated by single spaces.

### Canonicalize a JSON document

Decode the document first. Pass `JSON_THROW_ON_ERROR` to make malformed input raise a `JsonException`. Decode JSON objects as PHP objects to preserve the distinction between `{}` and `[]`.

```php
$document = '{"z":[],"message":"Привет","a":{}}';
$data = json_decode($document, associative: false, flags: JSON_THROW_ON_ERROR);

echo $canonicalizer->canonicalize($data);
// {"a":{},"message":"Привет","z":[]}
```

### Data mapping and errors

- PHP lists, including `[]`, become JSON arrays and keep their element order.
- Associative arrays and objects become JSON objects. At every nesting level, their keys are compared as UTF-16BE code units. Use `new stdClass()` to produce an empty JSON object.
- Strings are encoded as JSON string values. Unicode and forward slashes stay unescaped where JSON permits.
- The built-in encoder throws `Root23\JsonCanonicalizer\Exception\JsonEncodeException` for invalid UTF-8, unsupported values such as resources, and non-finite floats (`NAN`, `INF`, and `-INF`).
- The default float formatter rounds to a fixed precision. Some values can produce a different representation from ECMAScript's shortest round-trip format required by RFC 8785.

### Custom components

`JsonCanonicalizer` accepts a `JsonEncoderInterface` implementation through the `$jsonEncoder` constructor argument and a `ConverterInterface` implementation through `$converter` for hexadecimal output. To customize float formatting, supply the converter to `JsonEncoder` directly.

```php
use Root23\JsonCanonicalizer\Encoder\JsonEncoder;
use Root23\JsonCanonicalizer\JsonCanonicalizer;

// $converter implements Root23\JsonCanonicalizer\Converter\ConverterInterface.
$canonicalizer = new JsonCanonicalizer(
    jsonEncoder: new JsonEncoder(converter: $converter),
    converter: $converter,
);
```

## Contributing

Install the development dependencies and run the test suite and static analysis from the repository root.

```bash
composer install
composer test
composer phpstan
```

For serialization bugs, include a minimal input and the expected JSON in your issue or pull request.

Inspired by [aywan/php-json-canonicalization](https://github.com/aywan/php-json-canonicalization) and [cyberphone's work](https://github.com/cyberphone).
