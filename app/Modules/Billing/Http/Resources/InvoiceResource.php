<?php

declare(strict_types=1);

namespace App\Modules\Billing\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Laravel\Cashier\Invoice;

/**
 * @mixin Invoice
 */
class InvoiceResource extends JsonResource
{
    /**
     * @return array<string, string|bool|null>
     */
    public function toArray(Request $request): array
    {
        $stripeInvoice = $this->resource->asStripeInvoice();

        return [
            'id' => $stripeInvoice->id,
            'number' => $stripeInvoice->number,
            'date' => $this->date()->toIso8601String(),
            'total' => $this->total(),
            'status' => $stripeInvoice->status,
            'is_paid' => $this->isPaid(),
            'url' => $stripeInvoice->hosted_invoice_url,
        ];
    }
}
