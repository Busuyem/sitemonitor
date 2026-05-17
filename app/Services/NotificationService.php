<?php

namespace App\Services;

use App\Interfaces\NotificationServiceInterface;
use App\Mail\MonitorDownMail;
use App\Mail\MonitorUpMail;
use App\Models\Monitor;
use Illuminate\Support\Facades\Mail;

class NotificationService implements NotificationServiceInterface
{
    public function notifyDown(Monitor $monitor): void
    {
        $this->sendToAdmin(new MonitorDownMail($monitor));
    }

    public function notifyUp(Monitor $monitor): void
    {
        $this->sendToAdmin(new MonitorUpMail($monitor));
    }

    private function sendToAdmin(object $mailable): void
    {
        $adminEmail = config('uptime.admin_email');

        if (! is_string($adminEmail) || $adminEmail === '') {
            return;
        }

        Mail::to($adminEmail)->send($mailable);
    }
}
