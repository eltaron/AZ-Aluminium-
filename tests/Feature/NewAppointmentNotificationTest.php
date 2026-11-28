<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Customer;
use App\Notifications\NewAppointmentNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NewAppointmentNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_receives_email_and_database_notification_for_new_appointment(): void
    {
        Notification::fake();

        $customer = Customer::create([
            'company_name' => 'Acme Glass',
            'contact_name' => 'John Doe',
            'email' => 'john@example.com',
            'status' => 'active',
        ]);

        $appointment = Appointment::create([
            'customer_id' => $customer->id,
            'type' => 'survey',
            'status' => 'scheduled',
            'scheduled_at' => now()->addDays(2)->setTime(10, 0),
            'location' => 'Dubai, UAE',
            'customer_message' => 'Our surveyor will visit you on the scheduled date. Please prepare any relevant documents.',
        ]);

        $customer->notify(new NewAppointmentNotification($appointment));

        Notification::assertSentTo($customer, NewAppointmentNotification::class, function ($notification) use ($customer) {
            $array = $notification->toArray($customer);
            return $array['appointment_id'] === 1
                && $array['type'] === 'survey'
                && str_contains($array['message'], 'surveyor will visit');
        });
    }

    public function test_new_appointment_notification_is_logged_in_database(): void
    {
        $customer = Customer::create([
            'company_name' => 'Acme Glass',
            'contact_name' => 'John Doe',
            'email' => 'john@example.com',
            'status' => 'active',
        ]);

        $appointment = Appointment::create([
            'customer_id' => $customer->id,
            'type' => 'survey',
            'status' => 'scheduled',
            'scheduled_at' => now()->addDays(2)->setTime(10, 0),
            'location' => 'Dubai, UAE',
            'customer_message' => 'Please prepare any relevant documents.',
        ]);

        $customer->notify(new NewAppointmentNotification($appointment));

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $customer->id,
            'type' => NewAppointmentNotification::class,
        ]);
    }

    public function test_appointment_page_documents_customer_message(): void
    {
        $customer = Customer::create([
            'company_name' => 'Acme Glass',
            'contact_name' => 'John Doe',
            'email' => 'john@example.com',
            'status' => 'active',
        ]);

        Appointment::create([
            'customer_id' => $customer->id,
            'type' => 'installation',
            'status' => 'scheduled',
            'scheduled_at' => now()->addDays(3)->setTime(14, 0),
            'location' => 'Dubai, UAE',
            'latitude' => 25.2048,
            'longitude' => 55.2708,
            'customer_message' => 'Our installation team will arrive at the scheduled time.',
        ]);

        $this->withSession(['customer_id' => $customer->id])
            ->get(route('customer.appointments'))
            ->assertOk()
            ->assertSee('installation team will arrive');
    }
}