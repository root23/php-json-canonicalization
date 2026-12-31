<?php

declare(strict_types=1);

namespace Root23\JsonCanonicalizer\Converter;

interface ConverterInterface
{
    public function toEs6NumberFormat(float $number): string;

    public function toHexString(string $data): string;
}
