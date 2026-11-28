<?php

namespace App\Jobs;

use App\Services\CustomerSegmentationService;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SegmentCustomers implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(CustomerSegmentationService $segmentation, NotificationService $notification): void
    {
        $segments = $segmentation->segmentAll();
        $totalInactive = count($segments['inactive']);
        $totalPotential = count($segments['potential']);
        $totalRejected = count($segments['rejected_quotes']);

        $notification->notifyAdmins(
            'Customer Segmentation Complete',
            "Inactive: {$totalInactive}, Potential: {$totalPotential}, Rejected Quotes: {$totalRejected}"
        );
    }
}
