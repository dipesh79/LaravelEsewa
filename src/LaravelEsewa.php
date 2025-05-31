<?php

namespace Dipesh79\LaravelEsewa;

use Dipesh79\LaravelEsewa\DTO\EsewaDTO;

class LaravelEsewa
{
    private string $merchant_id;
    private string $env;

    public function __construct()
    {
        $this->merchant_id = config('esewa.scd');
        $this->env = config('esewa.env');
    }

    public function esewaCheckout(EsewaDTO $esewaDTO): string
    {
        if (!$this->merchant_id) {
            throw new \Exception("Please Enter Merchant Id");
        }

        $esewa_url = match($this->env) {
            "Sandbox" => "https://rc.esewa.com.np/epay/main?",
            "Live" => "https://esewa.com.np/epay/main/?",
            default => throw new \Exception("Please specify environment"),
        };

        return $esewa_url . http_build_query($esewaDTO->toArray());
    }
}
