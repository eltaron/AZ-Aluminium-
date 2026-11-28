<?php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Filament\Resources\TicketResource;
use App\Models\User;
use App\Notifications\TicketAssigned;
use App\Services\NotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreateTicket extends CreateRecord
{
    protected static string $resource = TicketResource::class;

    protected function afterCreate(): void
    {
        /** @var \App\Models\Ticket $ticket */
        $ticket = $this->record;

        // 1. تنبيه الأدمن بوجود تذكرة جديدة
        // الدالة الآن تقبل (العنوان، الرسالة، الرابط) كـ نصوص بعد تعديل الـ Service
        app(NotificationService::class)->notifyAdmins(
            'تذكرة دعم جديدة: ' . $ticket->title,
            "تم فتح تذكرة جديدة بالأولوية: {$ticket->priority}. يرجى مراجعة التفاصيل.",
            url('/admin/tickets/' . $ticket->id) // إضافة رابط التذكرة لسهولة الوصول
        );

        // 2. إشعار الموظف المسؤول إذا تم تعيينه
        if ($ticket->assigned_to) {
            $assignedUser = User::find($ticket->assigned_to);
            if ($assignedUser) {
                // إرسال الإشعار الخاص بالتعيين
                $assignedUser->notify(new TicketAssigned($ticket));
            }
        }
    }
}
