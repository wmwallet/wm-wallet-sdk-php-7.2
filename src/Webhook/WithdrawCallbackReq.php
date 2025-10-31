<?php

namespace Wmwallet\SDK\Webhook;

class WithdrawCallbackReq
{
    public $source_id;
    public $order_id;
    public $chain_id;
    public $coin_id;
    public $tag;
    public $amount;
    public $gas_fee;
    public $status;

    public function __construct($sourceId, $orderId, $chainId, $coinId, $tag, $amount, $gasFee, $status)
    {
        $this->source_id = $sourceId;
        $this->order_id = $orderId;
        $this->chain_id = $chainId;
        $this->coin_id = $coinId;
        $this->tag = $tag;
        $this->amount = $amount;
        $this->gas_fee = $gasFee;
        $this->status = $status;
    }
}