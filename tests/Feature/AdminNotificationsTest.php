<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AdminAlertNotification;
use App\Notifications\AppointmentReminderNotification;
use App\Notifications\Concerns\BuildsFilamentPayload;
use App\Notifications\ContactMessageNotification;
use App\Notifications\NewAppointmentNotification;
use App\Notifications\OrderStatusNotification;
use App\Notifications\PdfSubmissionNotification;
use App\Notifications\QuoteStatusNotification;
use App\Notifications\TicketAssigned;
use Filament\Notifications\Livewire\DatabaseNotifications;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_filament_payload_helper_injects_format_and_body(): void
    {
        $subject = new class
        {
            use BuildsFilamentPayload;

            public function payload(): array
            {
                return $this->filamentDatabasePayload(['title' => 'Hello', 'message' => 'World']);
            }
        };

        $payload = $subject->payload();

        $this->assertSame('filament', $payload['format']);
        $this->assertSame('Hello', $payload['title']);
        $this->assertSame('World', $payload['body']);
        $this->assertSame('World', $payload['message']);
        $this->assertSame([], $payload['actions']);
    }

    public function test_admin_alert_notification_appears_in_filament_database_bell(): void
    {
        $user = User::factory()->create();

        $user->notify(new AdminAlertNotification('New Ticket', 'A customer opened a ticket.'));

        $this->assertSame(
            1,
            $user->notifications()->where('data->format', 'filament')->count(),
        );

        $this->actingAs($user);

        $component = new DatabaseNotifications;

        $this->assertSame(1, $component->getUnreadNotificationsCount());

        $notification = $user->notifications()->first();

        $rendered = $component->getNotification($notification);

        $this->assertSame('New Ticket', $rendered->getTitle());
        $this->assertSame('A customer opened a ticket.', $rendered->getBody());
    }

    public function test_admin_database_notification_bell_ignores_non_filament_notifications(): void
    {
        $user = User::factory()->create();

        $user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\\Notifications\\LegacyNotification',
            'data' => ['title' => 'Legacy', 'message' => 'Should not show'],
        ]);

        $this->actingAs($user);

        $component = new DatabaseNotifications;

        $this->assertSame(0, $component->getUnreadNotificationsCount());
        $this->assertCount(0, $component->getNotifications()->items());
    }

    #[DataProvider('adminNotificationProvider')]
    public function test_admin_facing_notifications_use_filament_payload_trait(string $class): void
    {
        $this->assertContains(
            BuildsFilamentPayload::class,
            class_uses_recursive($class),
            "{$class} must use the BuildsFilamentPayload trait.",
        );
    }

    public static function adminNotificationProvider(): array
    {
        return [
            'admin alert' => [AdminAlertNotification::class],
            'quote status' => [QuoteStatusNotification::class],
            'order status' => [OrderStatusNotification::class],
            'contact message' => [ContactMessageNotification::class],
            'pdf submission' => [PdfSubmissionNotification::class],
            'ticket assigned' => [TicketAssigned::class],
            'new appointment' => [NewAppointmentNotification::class],
            'appointment reminder' => [AppointmentReminderNotification::class],
        ];
    }
}
