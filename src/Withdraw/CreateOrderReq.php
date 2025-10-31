<?php

namespace Wmwallet\SDK\Withdraw;

class CreateOrderReq
{
    public $source_id;
    public $chain_id;
    public $coin_id;
    public $address;
    public $tag;
    public $amount;
    public $callback_url;
    public $fiat_amount;
    public $symbol;
    public $exchange_rate;

    public function __construct($sourceId, $chainId, $coinId, $address, $tag, $amount, $callbackUrl, $fiatAmount = "0", $symbol = "", $exchangeRate = "0")
    {
        $this->source_id = $sourceId;
        $this->chain_id = $chainId;
        $this->coin_id = $coinId;
        $this->address = $address;
        $this->tag = $tag;
        $this->amount = $amount;
        $this->callback_url = $callbackUrl;
        $this->fiat_amount = $fiatAmount;
        $this->symbol = $symbol;
        $this->exchange_rate = $exchangeRate;
    }
}