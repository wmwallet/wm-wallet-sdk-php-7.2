<?php

namespace Wmwallet\SDK\Deposit;
class GetDetailReq
{
    public $source_id;

    public function __construct($sourceId)
    {
        $this->source_id = $sourceId;
    }
}
