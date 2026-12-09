<?php

declare(strict_types=1);

namespace App\Module\Orders;

final readonly class Order
{
    public function __construct(
        public string $number,
        public int $totalCents,
    ) {
    }
}
