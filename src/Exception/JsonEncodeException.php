<?php

declare(strict_types=1);

namespace Root23\JsonCanonicalizer\Exception;

final class JsonEncodeException extends AbstractCanonicalizerException
{
    public function __construct(string $message = '', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
