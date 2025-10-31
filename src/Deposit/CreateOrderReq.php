<?php

namespace Wmwallet\SDK\Deposit;

class CreateOrderReq
{
    public $source_id;
    public $chain_id;
    public $coin_id;
    public $fiat_amount;
    public $symbol;
    public $callback_url;
    public $exchange_rate;
    public $amount;

    public function __construct($sourceId, $chainId, $coinId, $fiatAmount, $symbol, $callbackUrl, $exchangeRate = "0", $amount = "0")
    {
        $this->source_id = $sourceId;
        $this->chain_id = $chainId;
        $this->coin_id = $coinId;
        $this->fiat_amount = $fiatAmount;
        $this->symbol = $symbol;
        $this->callback_url = $callbackUrl;
        $this->exchange_rate = $exchangeRate;
        $this->amount = $amount;
    }
}