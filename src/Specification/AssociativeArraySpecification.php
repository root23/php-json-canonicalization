<?php

declare(strict_types=1);

namespace Root23\JsonCanonicalizer\Specification;

final class AssociativeArraySpecification
{
    /**
     * @param array<array-key, mixed> $array
     */
    public function isSatisfiedBy(array $array): bool
    {
        return [] !== $array && !array_is_list($array);
    }
}
