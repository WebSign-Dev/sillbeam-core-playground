<?php

declare(strict_types=1);

namespace App\Module\Billing\Controller;

use App\Module\Orders\Order;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class InvoiceController
{
    #[Route('/invoice', name: 'app_invoice', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $order = new Order('ORD-1042', 4900);

        return new JsonResponse([
            'orderNumber' => $order->number,
            'totalCents' => $order->totalCents,
            'currency' => 'EUR',
        ]);
    }
}
