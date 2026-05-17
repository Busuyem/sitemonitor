<?php

namespace App\Interfaces;

use App\Models\Monitor;

interface NotificationServiceInterface
{
    public function notifyDown(Monitor $monitor): void;

    public function notifyUp(Monitor $monitor): void;
}
