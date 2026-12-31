<?php

declare(strict_types=1);

namespace Root23\JsonCanonicalizer;

use Root23\JsonCanonicalizer\Converter\Converter;
use Root23\JsonCanonicalizer\Converter\ConverterInterface;
use Root23\JsonCanonicalizer\Encoder\JsonEncoder;
use Root23\JsonCanonicalizer\Encoder\JsonEncoderInterface;

final class JsonCanonicalizer implements JsonCanonicalizerInterface
{
    public function __construct(
        private readonly JsonEncoderInterface $jsonEncoder = new JsonEncoder(),
        private readonly ConverterInterface $converter = new Converter(),
    ) {
    }

    /**
     * @inheritDoc
     */
    public function canonicalize(mixed $data): string
    {
        return $this->jsonEncoder->encode($data);
    }

    /**
     * @inheritDoc
     */
    public function canonicalizeAsHex(mixed $data): string
    {
        return $this->converter->toHexString($this->canonicalize($data));
    }
}
