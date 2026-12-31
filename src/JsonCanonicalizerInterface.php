<?php

declare(strict_types=1);

namespace Root23\JsonCanonicalizer;

use Root23\JsonCanonicalizer\Exception\AbstractCanonicalizerException;

interface JsonCanonicalizerInterface
{
    /**
     *  Canonicalize data to RFC 8785 JSON format.
     *
     *  Takes any PHP data structure (arrays, objects, scalars) and returns
     *  a deterministic JSON string following the RFC 8785 JSON Canonicalization
     *  Scheme (JCS) specification.
     *
     *  Key properties of the output:
     *  - Object keys are sorted using UTF-16BE code unit comparison
     *  - Numbers use ECMAScript Number.toString() format
     *  - No whitespace between elements
     *  - Unicode characters preserved (UTF-8 output)
     *
     * @param mixed $data The data to canonicalize (array, object, or scalar)
     *
     * @return string The canonical JSON representation
     *
     * @throws AbstractCanonicalizerException
     */
    public function canonicalize(mixed $data): string;

    /**
     * Canonicalize a JSON string to RFC 8785 JSON format.
     *
     * This is useful for canonicalizing raw request bodies.
     *
     * @param mixed $data The data to canonicalize (array, object, or scalar)
     *
     * @return string The canonical JSON representation
     *
     * @throws AbstractCanonicalizerException
     */
    public function canonicalizeAsHex(mixed $data): string;
}
