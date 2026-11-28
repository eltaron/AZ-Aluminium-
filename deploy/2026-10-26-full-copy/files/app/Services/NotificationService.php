<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\User;
use App\Models\Order;
use App\Models\Quote;
use App\Models\ContactMessage;
use App\Models\PdfSubmission;
use App\Notifications\QuoteStatusNotification;
use App\Notifications\OrderStatusNotification;
use App\Notifications\AppointmentReminderNotification;
use App\Notifications\ContactMessageNotification;
use App\Notifications\PdfSubmissionNotification;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminAlertNotification;
use App\Notifications\CustomerNoticeNotification;

class NotificationService
{
    /**
     * إشعار عند تغيير حالة عرض السعر
     */
    public function quoteStatusChanged(Quote $quote, string $oldStatus, string $newStatus): void
    {
        $notification = new QuoteStatusNotification($quote, $oldStatus, $newStatus);

        // إشعار العميل مباشرة (Customer هو الـ notifiable)
        if ($quote->customer) {
            $quote->customer->notify($notification);
        }

        // إشعار الموظف الذي أنشأ الطلب
        if ($quote->createdBy) {
            $quote->createdBy->notify($notification);
        }

        // إشعار الأدمن
        $admins = \App\Models\CustomerEvent::recipients();
        Notification::send($admins, $notification);
    }

    /**
     * إشعار عام للعميل (database فقط)
     */
    public function customerNotice(Customer $customer, string $title, string $body, string $type = 'system', ?string $url = null): void
    {
        $customer->notify(new CustomerNoticeNotification($title, $body, $type, $url));
    }

    /**
     * إشعار عند تغيير حالة الطلب (Order)
     */
    public function orderStatusChanged(Order $order, string $oldStatus, string $newStatus): void
    {
        $notification = new OrderStatusNotification($order, $oldStatus, $newStatus);

        if ($order->customer) {
            $order->customer->notify($notification);
        }

        if ($order->assignedTo) {
            $order->assignedTo->notify($notification);
        }

        $admins = \App\Models\CustomerEvent::recipients();
        Notification::send($admins, $notification);
    }

    /**
     * إشعار تذكير بالمواعيد
     */
    public function appointmentReminder($appointment): void
    {
        $notification = new AppointmentReminderNotification($appointment);

        if ($appointment->customer) {
            $appointment->customer->notify($notification);
        }

        if ($appointment->assignedTo) {
            $appointment->assignedTo->notify($notification);
        }
    }

    /**
     * الحل الصحيح لرسائل التواصل:
     * نمرر الموديل الحقيقي ContactMessage لنتجنب خطأ الـ TypeError
     */
    public function sendContactMessageNotification(ContactMessage $message): void
    {
        $admins = \App\Models\CustomerEvent::recipients();
        // إرسال الإشعار لجميع الأدمن
        \Illuminate\Support\Facades\Notification::send($admins, new ContactMessageNotification($message));
    }

    /**
     * إرسال تنبيه عام للأدمن (اختياري إذا كنت تحتاجه)
     */
    public function notifyAdmins(string $title, string $message, ?string $url = null): void
    {
        $admins = \App\Models\CustomerEvent::recipients();
        \Illuminate\Support\Facades\Notification::send($admins, new AdminAlertNotification($title, $message, $url));
    }

    /**
     * إشعار عند تسليم نموذج PDF جديد
     */
    public function sendPdfSubmissionNotification(PdfSubmission $submission): void
    {
        $admins = \App\Models\CustomerEvent::recipients();
        Notification::send($admins, new PdfSubmissionNotification($submission));
    }
}
