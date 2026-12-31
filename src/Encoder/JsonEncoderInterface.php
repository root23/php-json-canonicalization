<?php

declare(strict_types=1);

namespace Root23\JsonCanonicalizer\Encoder;

use Root23\JsonCanonicalizer\Exception\JsonEncodeException;

interface JsonEncoderInterface
{
    /**
     * @throws JsonEncodeException
     */
    public function encode(mixed $item): string;
}
