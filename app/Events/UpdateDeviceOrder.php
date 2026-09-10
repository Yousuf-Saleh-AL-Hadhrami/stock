<?php

namespace App\Events;

use App\Models\CustodyForm;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UpdateDeviceOrder
{
    use Dispatchable, SerializesModels;

    public CustodyForm $custodyForm;

    public function __construct(CustodyForm $custodyForm)
    {
        $this->custodyForm = $custodyForm;
    }
}