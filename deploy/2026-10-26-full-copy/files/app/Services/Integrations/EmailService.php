<?php

namespace App\Services\Integrations;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function sendEmail(string $to, string $subject, string $body, ?string $attachmentPath = null, ?int $createdBy = null): bool
    {
        try {
            Mail::send([], [], function ($message) use ($to, $subject, $body, $attachmentPath) {
                $message->to($to)
                    ->subject($subject)
                    ->html($body);
                if ($attachmentPath && file_exists($attachmentPath)) {
                    $message->attach($attachmentPath);
                }
            });

            $this->storeOutboundMessage($to, $subject . "\n" . $body, 'email', $createdBy);
            return true;
        } catch (\Exception $e) {
            Log::error('Email send failed: ' . $e->getMessage());
            return false;
        }
    }

    public function sendQuoteEmail(string $to, string $quoteNumber, string $pdfContent, ?string $locale = null): bool
    {
        $locale = $locale ?: 'en';
        $originalLocale = app()->getLocale();
        app()->setLocale($locale);
        try {
            $quote = \App\Models\Quote::where('quote_number', $quoteNumber)->first();
            if ($quote) {
                Mail::to($to)->locale($locale)->send(new \App\Mail\QuoteSentMail($quote, $pdfContent));
            } else {
                Mail::send([], [], function ($message) use ($to, $quoteNumber) {
                    $message->to($to)
                        ->from(\App\Support\EmailBranding::fromAddress(), \App\Support\EmailBranding::fromName())
                        ->subject(__('email.quote_minimal.subject', ['ref' => $quoteNumber]) . ' - ' . \App\Support\EmailBranding::siteName())
                        ->html(view('emails.quote-minimal', ['quoteNumber' => $quoteNumber])->render());
                });
            }
            return true;
        } catch (\Exception $e) {
            Log::error('Quote email failed: ' . $e->getMessage());
            return false;
        } finally {
            app()->setLocale($originalLocale);
        }
    }

    public function fetchEmails(): void
    {
        $host = config('mail.imap_host');
        $port = config('mail.imap_port', 993);
        $username = config('mail.imap_username');
        $password = config('mail.imap_password');

        if (!$host || !$username || !$password) return;

        try {
            $mailbox = imap_open("{{$host}:{$port}/imap/ssl/novalidate-cert}INBOX", $username, $password);
            if (!$mailbox) return;

            $emails = imap_search($mailbox, 'UNSEEN');
            if ($emails) {
                foreach ($emails as $emailId) {
                    $header = imap_headerinfo($mailbox, $emailId);
                    $from = $header->from[0]->mailbox . '@' . $header->from[0]->host;
                    $subject = $header->subject ?? '(No Subject)';
                    $body = imap_fetchbody($mailbox, $emailId, 1);

                    $conversation = Conversation::firstOrCreate(
                        ['channel' => 'email', 'contact_identifier' => $from],
                        ['contact_name' => $header->from[0]->personal ?? $from, 'status' => 'active', 'lifecycle_stage' => 'lead']
                    );

                    app(ConversationMatcher::class)->match($conversation);

                    Message::create([
                        'conversation_id' => $conversation->id,
                        'channel' => 'email',
                        'direction' => 'inbound',
                        'body' => $subject . "\n" . $body,
                        'from' => $from,
                    ]);

                    imap_setflag_full($mailbox, $emailId, '\\Seen');
                }
            }
            imap_close($mailbox);
        } catch (\Exception $e) {
            Log::error('Email fetch failed: ' . $e->getMessage());
        }
    }

    private function storeOutboundMessage(string $to, string $body, string $channel, ?int $createdBy = null): void
    {
        $conversation = Conversation::firstOrCreate(
            ['channel' => $channel, 'contact_identifier' => $to],
            ['status' => 'active', 'lifecycle_stage' => 'lead']
        );
        Message::create([
            'conversation_id' => $conversation->id,
            'channel' => $channel,
            'direction' => 'outbound',
            'body' => $body,
            'from' => 'system',
            'created_by' => $createdBy,
        ]);
    }
}
