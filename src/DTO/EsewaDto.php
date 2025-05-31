<?php

namespace Dipesh79\LaravelEsewa\DTO;

class EsewaDTO
{
    public function __construct(
        private int $amount,
        private int $tax_amount = 0,
        private int $service_charge = 0,
        private int $delivery_charge = 0,
        private string $order_id,
        private string $success_url,
        private string $failure_url,
    ) {}

    public function fromArray(array $data): self
    {
        return new self(
            amount: $data['amount'],
            tax_amount: $data['tax_amount'],
            service_charge: $data['service_charge'],
            delivery_charge: $data['delivery_charge'],
            order_id: $data['order_id'],
            success_url: $data['success_url'],
            failure_url: $data['failure_url'],
        );
    }

    public function toArray(): array
    {
        return [
            'amount' => $this->amount,
            'tax_amount' => $this->tax_amount,
            'service_charge' => $this->service_charge,
            'delivery_charge' => $this->delivery_charge,
            'order_id' => $this->order_id,
            'success_url' => $this->success_url,
            'failure_url' => $this->failure_url,
        ];
    }
}