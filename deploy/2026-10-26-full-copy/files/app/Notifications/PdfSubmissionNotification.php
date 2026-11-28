<?php

namespace App\Notifications;

use App\Models\PdfSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\Concerns\BuildsFilamentPayload;

class PdfSubmissionNotification extends Notification implements ShouldQueue
{
    use Queueable;
    use BuildsFilamentPayload;

    public function __construct(public PdfSubmission $submission) {}

    public function via(object $notifiable): array
    {
        return \App\Support\EmailTemplates::channels('staff_pdf_submission', ['mail', 'database']);
    }

    public function toMail(object $notifiable): MailMessage
    {
        return \App\Support\EmailTemplates::mailMessage('staff_pdf_submission', [
            'form_type' => PdfSubmission::pdfTypes()[$this->submission->pdf_type]['name'] ?? $this->submission->pdf_type,
            'user_name' => $this->submission->user?->name,
            'user_email' => $this->submission->user?->email,
            'submitted_at' => fn () => \App\Support\EmailTemplates::date($this->submission->created_at, true),
        ], \App\Support\EmailTemplates::adminUrl(\App\Filament\Resources\PdfSubmissionResource::class, $this->submission), $notifiable);
    }

    public function toArray(object $notifiable): array
    {
        $typeName = PdfSubmission::pdfTypes()[$this->submission->pdf_type]['name'] ?? $this->submission->pdf_type;

        return $this->filamentDatabasePayload([
            'title' => admin_t('New PDF Form Submission'),
            'message' => "{$typeName} submitted by {$this->submission->user->name}.",
            'pdf_submission_id' => $this->submission->id,
            'pdf_type' => $typeName,
            'user_name' => $this->submission->user->name,
            'user_email' => $this->submission->user->email,
            'icon' => 'heroicon-o-document-arrow-down',
            'iconColor' => 'info',
        ]);
    }
}
