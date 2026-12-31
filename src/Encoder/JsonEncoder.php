<?php

declare(strict_types=1);

namespace Root23\JsonCanonicalizer\Encoder;

use Root23\JsonCanonicalizer\Converter\Converter;
use Root23\JsonCanonicalizer\Converter\ConverterInterface;
use Root23\JsonCanonicalizer\Exception\JsonEncodeException;
use Root23\JsonCanonicalizer\Specification\AssociativeArraySpecification;

final class JsonEncoder implements JsonEncoderInterface
{
    private const ENCODING = 'UTF-16BE';
    private const JSON_ENCODE_FLAGS = JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

    public function __construct(
        private readonly ConverterInterface $converter = new Converter(),
        private readonly AssociativeArraySpecification $associativeArraySpecification = new AssociativeArraySpecification(),
    ) {
    }

    public function encode(mixed $item): string
    {
        if (is_float($item)) {
            try {
                return $this->converter->toEs6NumberFormat($item);
            } catch (\LogicException $exception) {
                throw new JsonEncodeException($exception->getMessage(), $exception->getCode(), $exception);
            }
        }

        if (!is_array($item) && !is_object($item)) {
            return $this->encodeJsonValue($item);
        }

        if (is_array($item) && !$this->associativeArraySpecification->isSatisfiedBy($item)) {
            $result = '[';

            $hasNext = false;
            foreach ($item as $element) {
                if ($hasNext) {
                    $result .= ',';
                }

                $hasNext = true;

                $result .= $this->encode($element);
            }

            return $result . ']';
        }

        if (is_object($item)) {
            $item = (array) $item;
        }

        uksort($item, static function (string $a, string $b): int {
            $a = mb_convert_encoding($a, self::ENCODING);
            $b = mb_convert_encoding($b, self::ENCODING);

            return strcmp($a, $b);
        });

        $result = '{';
        $hasNext = false;
        foreach ($item as $key => $value) {
            if ($hasNext) {
                $result .= ',';
            }

            $hasNext = true;
            $result .= $this->encodeJsonValue((string) $key) . ':' . $this->encode($value);
        }

        return $result . '}';
    }

    private function encodeJsonValue(mixed $value): string
    {
        try {
            return json_encode($value, self::JSON_ENCODE_FLAGS);
        } catch (\JsonException $e) {
            throw new JsonEncodeException($e->getMessage(), $e->getCode(), $e);
        }
    }
}
