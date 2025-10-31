<?php

namespace Wmwallet\SDK\Webhook;

class WithdrawCallbackResp
{
    public $code;
    public $msg;

    public function __construct(int $code, string $msg)
    {
        $this->code = $code;
        $this->msg = $msg;
    }
}
