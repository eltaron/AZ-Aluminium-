<?php

namespace App\Console\Commands;

use App\Jobs\SegmentCustomers;
use Illuminate\Console\Command;

class SegmentCustomersCommand extends Command
{
    protected $signature = 'app:segment-customers';
    protected $description = 'Run customer segmentation';

    public function handle()
    {
        SegmentCustomers::dispatch();
        $this->info('Customer segmentation job dispatched.');
    }
}
