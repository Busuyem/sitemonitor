<?php

namespace App\Exceptions;

use Exception;

class MonitorNotFoundException extends Exception
{
    public function __construct()
    {
        parent::__construct('Monitor not found.');
    }
}
