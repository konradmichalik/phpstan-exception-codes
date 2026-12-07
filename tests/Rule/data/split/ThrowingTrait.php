<?php

declare(strict_types=1);

namespace ExceptionCodesData\Split;

trait ThrowingTrait
{
    public function fail(): never
    {
        throw new \RuntimeException('trait', 1726358010);
    }
}
