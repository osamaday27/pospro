<?php

namespace App\Exceptions;

use RuntimeException;

/** تُرمى عند محاولة سحب كمية أكبر من الرصيد المتاح لصنف في مخزن. */
class InsufficientStockException extends RuntimeException
{
    public function __construct(
        public readonly int $productId,
        public readonly float $requested,
        public readonly float $available,
    ) {
        parent::__construct(sprintf(
            'Insufficient stock for product #%d (requested %s, available %s).',
            $productId,
            rtrim(rtrim(number_format($requested, 4, '.', ''), '0'), '.'),
            rtrim(rtrim(number_format($available, 4, '.', ''), '0'), '.'),
        ));
    }
}
