<?php

namespace App\Console\Commands;

use App\Services\Integrations\ConversationMatcher;
use Illuminate\Console\Command;

class MatchConversationsCommand extends Command
{
    protected $signature = 'app:match-conversations';
    protected $description = 'Link conversations to customers by email or phone';

    public function handle(ConversationMatcher $matcher)
    {
        $matched = $matcher->matchAll();

        $this->info("Conversations matched: {$matched}");
    }
}
