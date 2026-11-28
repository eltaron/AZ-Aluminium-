<?php

namespace App\Console\Commands;

use App\Services\Integrations\EmailService;
use Illuminate\Console\Command;

class FetchEmailsCommand extends Command
{
    protected $signature = 'app:fetch-emails';
    protected $description = 'Fetch incoming emails via IMAP';

    public function handle(EmailService $emailService)
    {
        $emailService->fetchEmails();
        $this->info('Emails fetched.');
    }
}
