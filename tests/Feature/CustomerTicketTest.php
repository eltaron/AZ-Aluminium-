<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CustomerTicketTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): Customer
    {
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $customer = Customer::create([
            'email' => 'ticket-customer@example.com',
            'contact_name' => 'Ticket User',
            'company_name' => 'Ticket Co',
            'status' => 'customer',
        ]);
        session()->put('customer_id', $customer->id);
        return $customer;
    }

    public function test_create_ticket_stores_attachments_and_links_order_ref(): void
    {
        Storage::fake('public');

        $customer = $this->customer();
        $order = Order::create([
            'customer_id' => $customer->id,
            'order_number' => 'ORD-20260101-0001',
            'status' => 'processing',
            'total' => 100,
        ]);

        $image = UploadedFile::fake()->image('issue.jpg', 100, 100);
        $video = UploadedFile::fake()->create('clip.mp4', 100, 'video/mp4');

        $response = $this->post(route('customer.tickets.create'), [
            'subject' => 'Broken glass panel',
            'priority' => 'high',
            'message' => 'The glass panel arrived cracked.',
            'order_ref' => $order->order_number,
            'attachments' => [$image, $video],
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $ticket = Ticket::first();
        $this->assertNotNull($ticket);
        $this->assertSame('Broken glass panel', $ticket->subject);
        $this->assertSame($order->id, $ticket->order_id);
        $this->assertSame('high', $ticket->priority);
        $this->assertSame('open', $ticket->status);

        $message = TicketMessage::where('ticket_id', $ticket->id)->first();
        $this->assertNotNull($message);
        $this->assertCount(2, $message->attachments);
        $this->assertSame('issue.jpg', $message->attachments[0]['name']);
        Storage::disk('public')->assertExists($message->attachments[0]['path']);
    }

    public function test_create_ticket_accepts_free_text_subject_and_ignores_unknown_order_ref(): void
    {
        Storage::fake('public');
        $this->customer();

        $response = $this->post(route('customer.tickets.create'), [
            'subject' => 'Custom issue subject',
            'priority' => 'low',
            'message' => 'Please help.',
            'order_ref' => 'ORD-NOT-EXIST',
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $ticket = Ticket::first();
        $this->assertSame('Custom issue subject', $ticket->subject);
        $this->assertNull($ticket->order_id);
    }

    public function test_customer_tickets_page_renders(): void
    {
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $customer = Customer::create([
            'email' => 'tickets-page@example.com',
            'contact_name' => 'Page User',
            'company_name' => 'Page Co',
            'status' => 'customer',
        ]);
        session()->put('customer_id', $customer->id);

        Ticket::create([
            'customer_id' => $customer->id,
            'subject' => 'Existing ticket',
            'description' => 'Old message',
            'priority' => 'medium',
            'status' => 'open',
        ]);

        $this->get(route('customer.tickets'))
            ->assertOk()
            ->assertSee('ntSubject', false)
            ->assertSee('ntUploadZone', false)
            ->assertSee('Existing ticket', false);
    }

    public function test_reply_ticket_supports_attachments(): void
    {
        Storage::fake('public');
        $customer = $this->customer();

        $ticket = Ticket::create([
            'customer_id' => $customer->id,
            'subject' => 'Help',
            'description' => 'Initial message',
            'priority' => 'medium',
            'status' => 'open',
        ]);
        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => null,
            'message' => 'Initial message',
        ]);

        $image = UploadedFile::fake()->image('reply.png', 50, 50);

        $response = $this->post(route('customer.tickets.reply', $ticket), [
            'message' => 'See the attached photo.',
            'attachments' => [$image],
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $message = TicketMessage::where('ticket_id', $ticket->id)->latest('id')->first();
        $this->assertSame('See the attached photo.', $message->message);
        $this->assertCount(1, $message->attachments);
        $this->assertSame('reply.png', $message->attachments[0]['name']);
    }
}