<?php

namespace App\Jobs;

use App\Models\Vehicle;
use App\Models\Driver;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ExpiryMonitor implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Starting document expiry check...");

        // Check Vehicle RC/Insurance
        $vehicles = Vehicle::whereBetween('rc_expiry', [now(), now()->addDays(30)])
            ->orWhereBetween('insurance_expiry', [now(), now()->addDays(30)])
            ->get();

        foreach ($vehicles as $v) {
            $this->notify($v->company_id, "VEHICLE_EXPIRY", "Vehicle {$v->registration_number} document expiring soon.");
        }

        // Check Driver License
        $drivers = Driver::whereBetween('license_expiry', [now(), now()->addDays(30)])->get();

        foreach ($drivers as $d) {
            $dateStr = $d->license_expiry instanceof \Carbon\Carbon
                ? $d->license_expiry->format('d M Y')
                : \Carbon\Carbon::parse($d->license_expiry)->format('d M Y');
            $this->notify($d->company_id, "DRIVER_EXPIRY", "Driver {$d->name} license expiring on {$dateStr}.");
        }
    }

    protected function notify($company_id, $type, $message)
    {
        // Simulate WhatsApp/Email/SMS Notification
        Log::info("[Notification Sent] CompanyID: {$company_id} | Type: {$type} | Alert: {$message}");
    }
}
