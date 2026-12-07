<?php

declare(strict_types=1);

namespace ExceptionCodesData\Split;

final class SameCodeThrower
{
    public function fail(): never
    {
        throw new \LogicException('class', 1726358010);
    }
}
