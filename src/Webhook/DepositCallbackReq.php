<?php

namespace Wmwallet\SDK\Webhook;

class DepositCallbackReq
{
    public $source_id;
    public $order_id;
    public $fiat_amount;
    public $exchange_rate;
    public $symbol;
    public $amount;
    public $service_fee;
    public $status;

    public function __construct($source_id, $order_id, $fiat_amount, $exchange_rate, $symbol, $amount, $serviceFee, $status)
    {
        $this->source_id = $source_id;
        $this->order_id = $order_id;
        $this->fiat_amount = $fiat_amount;
        $this->exchange_rate = $exchange_rate;
        $this->symbol = $symbol;
        $this->amount = $amount;
        $this->service_fee = $serviceFee;
        $this->status = $status;
    }
}