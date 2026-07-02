<?php

namespace Dipesh79\LaravelEsewa\V2;

use Exception;
use Illuminate\Support\Facades\Http;

class LaravelEsewa
{
    private $merchant_id;
    private string $url;

    private string $secret;

    public function __construct()
    {
        $this->merchant_id = config('esewa.scd');
        $this->url = config('esewa.url');
        $this->secret = config('esewa.secret');
    }

    /**
     * @throws Exception
     */
    public function generateFormData(
        $amount,
        $order_id,
        $tax_amount = 0,
        $service_charge = 0,
        $delivery_charge = 0,
        $su,
        $fu
    ): array {
        if (!$this->url) {
            throw new \Exception("Esewa Url is not set in config file");
        }
        if (!$this->merchant_id) {
            throw new \Exception("Esewa Merchant ID is not set in config file");
        }
        if (!$this->secret) {
            throw new \Exception("Esewa Secret is not set in config file");
        }
        $totalAmount = $amount + $tax_amount + $delivery_charge+$service_charge;
        $signed_field_names = "total_amount,transaction_uuid,product_code";
        $data = "total_amount=$totalAmount,transaction_uuid=$order_id,product_code=$this->merchant_id";
        $signature = hash_hmac('sha256', $data, $this->secret, true);
        $signature = base64_encode($signature);
        return [
            'amount' => $amount,
            'tax_amount' => $tax_amount,
            'total_amount' => $totalAmount,
            'transaction_uuid' => $order_id,
            'product_code' => $this->merchant_id,
            'product_service_charge' => $service_charge,
            'product_delivery_charge' => $delivery_charge,
            'success_url' => $su,
            'failure_url' => $fu,
            'signed_field_names' => $signed_field_names,
            'signature' => $signature
        ];
    }

    public function checkStatus($amount, $transaction_id): array
    {
        $url = config('esewa.statusUrl')."/transaction/status/?product_code=$this->merchant_id&total_amount=$amount&transaction_uuid=$transaction_id";
        $response = Http::get($url);
        return $response->json();
    }

}
