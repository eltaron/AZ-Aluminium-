<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\ProjectMilestone;
use App\Models\ProjectStage;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TechnicianPortalTest extends TestCase
{
    use RefreshDatabase;

    protected User $tech;
    protected User $otherTech;
    protected Customer $customer;
    protected Order $order;
    protected Appointment $appointment;
    protected Project $project;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'technician', 'guard_name' => 'web']);
        Role::create(['name' => 'admin', 'guard_name' => 'web']);

        $this->tech = User::create([
            'name' => 'John Technician',
            'email' => 'tech@azaluminium.nl',
            'password' => 'secret123',
        ]);
        $this->tech->assignRole('technician');

        $this->otherTech = User::create([
            'name' => 'Jane Technician',
            'email' => 'jane@azaluminium.nl',
            'password' => 'secret123',
        ]);
        $this->otherTech->assignRole('technician');

        $this->customer = Customer::create([
            'company_name' => 'Glass Co BV',
            'contact_name' => 'Jan de Vries',
            'email' => 'jan@glassco.nl',
            'address' => 'Stationsstraat 12, Utrecht',
            'status' => 'active',
        ]);

        $this->order = Order::create([
            'customer_id' => $this->customer->id,
            'status' => 'confirmed',
            'subtotal' => 1000,
            'discount' => 0,
            'total' => 1210,
        ]);

        $this->appointment = Appointment::create([
            'customer_id' => $this->customer->id,
            'order_id' => $this->order->id,
            'type' => 'installation',
            'status' => 'scheduled',
            'scheduled_at' => now(),
            'location' => 'Main Site',
            'latitude' => 52.0907,
            'longitude' => 5.1214,
            'notes' => 'Bring drill and ladder',
            'customer_message' => 'Doors must be fitted before 15:00',
            'assigned_to' => $this->tech->id,
        ]);

        $this->project = Project::create([
            'customer_id' => $this->customer->id,
            'order_id' => $this->order->id,
            'name' => 'Glass Facade Renovation',
            'status' => 'in_progress',
            'progress' => 40,
            'location' => 'Main Site',
            'assigned_to' => $this->tech->id,
            'tasks' => [
                ['name' => 'Remove old frames', 'done' => true, 'completed' => true],
                ['name' => 'Install new glass', 'done' => false, 'completed' => false],
            ],
        ]);

        ProjectStage::create([
            'project_id' => $this->project->id,
            'label' => 'Foundation',
            'description' => 'Groundwork complete',
            'status' => 'completed',
            'assigned_to' => $this->tech->id,
            'started_at' => now()->subDays(3),
            'completed_at' => now()->subDay(),
        ]);

        ProjectStage::create([
            'project_id' => $this->project->id,
            'label' => 'Framing',
            'description' => 'Aluminium frames installed',
            'status' => 'in_progress',
            'assigned_to' => $this->tech->id,
            'started_at' => now(),
        ]);
    }

    private function actingAsTech(): void
    {
        $this->actingAs($this->tech);
    }

    // ─── ROUTES & AUTH ───────────────────────────────────────────

    public function test_technician_routes_are_registered(): void
    {
        $names = [
            'technician.dashboard',
            'technician.appointments',
            'technician.projects',
            'technician.project-detail',
            'technician.messages',
            'technician.notifications',
            'technician.profile',
            'technician.appointments.start',
            'technician.appointments.complete',
            'technician.appointments.issue',
            'technician.projects.progress',
            'technician.projects.notes',
            'technician.projects.tasks.toggle',
            'technician.projects.tasks.add',
            'technician.tickets.reply',
            'technician.messages.contact-admin',
            'technician.notifications.read',
            'technician.notifications.read-all',
            'technician.profile.update',
            'technician.profile.password',
            'technician.profile.notifications',
            'technician.profile.token',
        ];

        foreach ($names as $name) {
            $this->assertArrayHasKey($name, app('router')->getRoutes()->getRoutesByName());
        }
    }

    public function test_guest_is_redirected_to_login_on_technician_pages(): void
    {
        foreach (['dashboard', 'appointments', 'projects', 'messages', 'notifications', 'profile'] as $page) {
            $this->get(route("technician.$page"))
                ->assertRedirect(route('login'));
        }
    }

    // ─── PAGE RENDERING ──────────────────────────────────────────

    public function test_dashboard_renders_today_appointment_with_details(): void
    {
        $this->actingAsTech();

        $this->get(route('technician.dashboard'))
            ->assertOk()
            ->assertSee('Glass Facade Renovation')
            ->assertSee($this->order->order_number)
            ->assertSee('Doors must be fitted before 15:00');
    }

    public function test_appointments_page_renders_appointment_details(): void
    {
        $this->actingAsTech();

        $this->get(route('technician.appointments'))
            ->assertOk()
            ->assertSee($this->order->order_number)
            ->assertSee('Bring drill and ladder')
            ->assertSee('Doors must be fitted before 15:00')
            ->assertSee('Main Site')
            ->assertSee('Jan de Vries');
    }

    public function test_projects_page_renders_assigned_projects(): void
    {
        $this->actingAsTech();

        $this->get(route('technician.projects'))
            ->assertOk()
            ->assertSee('Glass Facade Renovation')
            ->assertSee('Jan de Vries');
    }

    public function test_project_detail_renders_stages_notes_and_appointments(): void
    {
        $this->actingAsTech();

        $this->get(route('technician.project-detail', ['id' => $this->project->id]))
            ->assertOk()
            ->assertSee('Glass Facade Renovation')
            ->assertSee('Foundation')
            ->assertSee('Framing')
            ->assertSee('Groundwork complete')
            ->assertSee('Install new glass')
            ->assertSee($this->order->order_number)
            ->assertSee('Bring drill and ladder')
            ->assertSee('Doors must be fitted before 15:00');
    }

    public function test_project_detail_emits_add_task_javascript_with_route(): void
    {
        $this->actingAsTech();

        $html = $this->get(route('technician.project-detail', ['id' => $this->project->id]))->getContent();

        $this->assertStringContainsString('function addTask()', $html);
        $this->assertStringContainsString('technician/projects/' . $this->project->id . '/tasks', $html);
        $this->assertStringContainsString('X-CSRF-TOKEN', $html);
    }

    public function test_project_detail_renders_order_items_quote_milestones_and_activity(): void
    {
        $this->actingAsTech();

        OrderItem::create([
            'order_id' => $this->order->id,
            'product_name' => 'Aluminium Facade Panel',
            'sku' => 'AFP-100',
            'quantity' => 4,
            'unit_price' => 250,
            'subtotal' => 1000,
            'tax_rate' => 21,
            'tax_amount' => 210,
            'status' => 'pending',
        ]);

        $quote = Quote::create([
            'customer_id' => $this->customer->id,
            'status' => 'active',
            'subtotal' => 900,
            'discount_amount' => 50,
            'total' => 850,
            'currency' => 'EUR',
            'valid_until' => now()->addDays(30),
        ]);
        QuoteItem::create([
            'quote_id' => $quote->id,
            'product_name' => 'Aluminium Facade Panel',
            'sku' => 'AFP-100',
            'quantity' => 4,
            'unit_price' => 225,
            'subtotal' => 900,
        ]);
        $this->order->update(['quote_id' => $quote->id]);

        ProjectMilestone::create([
            'project_id' => $this->project->id,
            'title' => 'Foundation poured',
            'description' => 'Concrete base complete',
            'due_date' => now()->addDays(5),
            'status' => 'pending',
            'sort_order' => 1,
        ]);
        ProjectMilestone::create([
            'project_id' => $this->project->id,
            'title' => 'Frames installed',
            'description' => 'All frames mounted',
            'due_date' => now()->subDay(),
            'completed_date' => now(),
            'status' => 'completed',
            'sort_order' => 2,
        ]);

        ProjectActivity::create([
            'project_id' => $this->project->id,
            'user_id' => $this->tech->id,
            'action' => 'progress_updated',
            'label' => 'Progress updated',
            'description' => 'Progress changed from 30% to 40%',
            'happened_at' => now()->subHour(),
        ]);

        $this->get(route('technician.project-detail', ['id' => $this->project->id]))
            ->assertOk()
            ->assertSee('Aluminium Facade Panel')
            ->assertSee('AFP-100')
            ->assertSee($quote->quote_number)
            ->assertSee('Foundation poured')
            ->assertSee('Frames installed')
            ->assertSee('Progress updated');
    }

    public function test_messages_page_renders_assigned_tickets(): void
    {
        $ticket = Ticket::create([
            'customer_id' => $this->customer->id,
            'subject' => 'Broken hinge on back door',
            'description' => 'Hinge needs replacement',
            'priority' => 'high',
            'status' => 'open',
            'assigned_to' => $this->tech->id,
        ]);
        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $this->tech->id,
            'message' => 'Checking availability',
        ]);

        $this->actingAsTech();

        $this->get(route('technician.messages'))
            ->assertOk()
            ->assertSee('Broken hinge on back door')
            ->assertSee('Jan de Vries');
    }

    public function test_notifications_page_renders_with_notifications(): void
    {
        $this->tech->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => \App\Notifications\NewAppointmentNotification::class,
            'data' => json_encode(['title' => 'New Appointment Scheduled', 'message' => 'Check schedule']),
        ]);

        $this->actingAsTech();

        $this->get(route('technician.notifications'))
            ->assertOk()
            ->assertSee('New Appointment Scheduled');
    }

    public function test_profile_page_renders_user_and_stats(): void
    {
        $this->actingAsTech();

        $this->get(route('technician.profile'))
            ->assertOk()
            ->assertSee('John Technician')
            ->assertSee('tech@azaluminium.nl');
    }

    // ─── APPOINTMENT ACTIONS ─────────────────────────────────────

    public function test_start_appointment_marks_it_in_progress(): void
    {
        $this->actingAsTech();

        $this->post(route('technician.appointments.start', ['appointment' => $this->appointment->id]))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('appointments', [
            'id' => $this->appointment->id,
            'status' => 'in_progress',
        ]);
        $this->assertNotNull(Appointment::find($this->appointment->id)->started_at);
    }

    public function test_cannot_start_appointment_assigned_to_another_technician(): void
    {
        $appointment = Appointment::create([
            'customer_id' => $this->customer->id,
            'order_id' => $this->order->id,
            'type' => 'inspection',
            'status' => 'scheduled',
            'scheduled_at' => now()->addDay(),
            'location' => 'Other Site',
            'latitude' => 52.1,
            'longitude' => 5.2,
            'assigned_to' => $this->otherTech->id,
        ]);

        $this->actingAsTech();

        $this->post(route('technician.appointments.start', ['appointment' => $appointment->id]))
            ->assertForbidden();

        $this->assertDatabaseHas('appointments', ['id' => $appointment->id, 'status' => 'scheduled']);
    }

    public function test_complete_appointment_marks_it_completed(): void
    {
        $appointment = Appointment::create([
            'customer_id' => $this->customer->id,
            'order_id' => $this->order->id,
            'type' => 'installation',
            'status' => 'in_progress',
            'scheduled_at' => now(),
            'location' => 'Main Site',
            'latitude' => 52.0907,
            'longitude' => 5.1214,
            'assigned_to' => $this->tech->id,
        ]);

        $this->actingAsTech();

        $this->post(route('technician.appointments.complete', ['appointment' => $appointment->id]))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('appointments', ['id' => $appointment->id, 'status' => 'completed']);
        $this->assertNotNull(Appointment::find($appointment->id)->completed_at);
    }

    public function test_report_issue_updates_notes_and_status(): void
    {
        $this->actingAsTech();

        $this->post(route('technician.appointments.issue', ['appointment' => $this->appointment->id]), [
            'issue_type' => 'material',
            'description' => 'Frame is damaged in transport',
        ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $appointment = Appointment::find($this->appointment->id);
        $this->assertSame('issue_reported', $appointment->status);
        $this->assertStringContainsString('Frame is damaged in transport', $appointment->getTranslation('notes', app()->getLocale()));
    }

    public function test_report_issue_requires_description(): void
    {
        $this->actingAsTech();

        $this->post(route('technician.appointments.issue', ['appointment' => $this->appointment->id]), [
            'description' => '',
        ])->assertSessionHasErrors('description');
    }

    // ─── PROJECT ACTIONS ─────────────────────────────────────────

    public function test_update_project_progress(): void
    {
        $this->actingAsTech();

        $this->patch(route('technician.projects.progress', ['project' => $this->project->id]), [
            'progress' => 70,
        ])
            ->assertOk()
            ->assertJson(['success' => true, 'progress' => 70]);

        $this->assertDatabaseHas('projects', ['id' => $this->project->id, 'progress' => 70]);
    }

    public function test_auto_complete_project_at_100_percent(): void
    {
        $this->actingAsTech();

        $this->patch(route('technician.projects.progress', ['project' => $this->project->id]), [
            'progress' => 100,
        ])->assertOk();

        $this->assertDatabaseHas('projects', ['id' => $this->project->id, 'progress' => 100, 'status' => 'completed']);
    }

    public function test_cannot_update_project_assigned_to_another_technician(): void
    {
        $project = Project::create([
            'customer_id' => $this->customer->id,
            'name' => 'Other Project',
            'status' => 'in_progress',
            'progress' => 10,
            'assigned_to' => $this->otherTech->id,
        ]);

        $this->actingAsTech();

        $this->patch(route('technician.projects.progress', ['project' => $project->id]), [
            'progress' => 50,
        ])->assertForbidden();
    }

    public function test_add_project_note_appends_to_notes(): void
    {
        $this->actingAsTech();

        $this->post(route('technician.projects.notes', ['project' => $this->project->id]), [
            'note' => 'Customer approved new color',
        ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $raw = json_decode((string) Project::find($this->project->id)->getRawOriginal('notes'), true);
        $texts = is_array($raw) ? array_column($raw, 'text') : [];

        $this->assertContains('Customer approved new color', $texts);
    }

    public function test_add_task_and_toggle_task(): void
    {
        $this->actingAsTech();

        $this->withHeader('Accept', 'application/json')
            ->json('POST', route('technician.projects.tasks.add', ['project' => $this->project->id]), [
                'task' => 'Order silicone sealant JSON',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $tasks = Project::find($this->project->id)->tasks;
        $this->assertCount(3, $tasks);
        $this->assertSame('Order silicone sealant JSON', end($tasks)['name']);

        $this->post(route('technician.projects.tasks.toggle', ['project' => $this->project->id]), [
            'index' => 2,
            'done' => true,
        ])->assertOk();

        $tasks = Project::find($this->project->id)->tasks;
        $this->assertTrue($tasks[2]['done']);
    }

    // ─── TICKETS / MESSAGES ──────────────────────────────────────

    public function test_reply_to_ticket_creates_message_and_moves_to_in_progress(): void
    {
        $ticket = Ticket::create([
            'customer_id' => $this->customer->id,
            'subject' => 'Rear door leak',
            'description' => 'Water enters under the door',
            'priority' => 'medium',
            'status' => 'open',
            'assigned_to' => $this->tech->id,
        ]);

        $this->actingAsTech();

        $this->post(route('technician.tickets.reply', ['ticket' => $ticket->id]), [
            'message' => 'I will inspect it tomorrow',
        ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('ticket_messages', [
            'ticket_id' => $ticket->id,
            'user_id' => $this->tech->id,
            'message' => 'I will inspect it tomorrow',
        ]);
        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'in_progress']);
    }

    public function test_contact_admin_creates_ticket_without_customer(): void
    {
        $this->actingAsTech();

        $this->post(route('technician.messages.contact-admin'), [
            'subject' => 'Need more mounting brackets',
            'message' => 'Supplies are running low for the facade project',
        ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $ticket = Ticket::where('subject', 'like', '%Need more mounting brackets%')->first();
        $this->assertNotNull($ticket);
        $this->assertNull($ticket->customer_id);
        $this->assertSame('open', $ticket->status);
        $this->assertDatabaseHas('ticket_messages', [
            'ticket_id' => $ticket->id,
            'message' => 'Supplies are running low for the facade project',
        ]);
    }

    // ─── NOTIFICATIONS ───────────────────────────────────────────

    public function test_mark_notification_read(): void
    {
        $notification = $this->tech->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => \App\Notifications\NewAppointmentNotification::class,
            'data' => json_encode(['title' => 'Test', 'message' => 'Hi']),
        ]);

        $this->actingAsTech();

        $this->post(route('technician.notifications.read', ['id' => $notification->id]))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertNotNull($this->tech->notifications()->find($notification->id)->read_at);
    }

    public function test_mark_all_notifications_read(): void
    {
        foreach (range(1, 2) as $i) {
            $this->tech->notifications()->create([
                'id' => (string) Str::uuid(),
                'type' => \App\Notifications\NewAppointmentNotification::class,
                'data' => json_encode(['title' => "Test $i", 'message' => 'Hi']),
            ]);
        }

        $this->actingAsTech();

        $this->post(route('technician.notifications.read-all'))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame(0, $this->tech->unreadNotifications()->count());
    }

    // ─── PROFILE / ACCOUNT ───────────────────────────────────────

    public function test_update_profile_saves_technician_fields(): void
    {
        $this->actingAsTech();

        $this->put(route('technician.profile.update'), [
            'name' => 'John Technician Jr',
            'phone' => '+31612345678',
            'vehicle_plate' => 'AZ-202-TC',
            'department' => 'Installation',
        ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('users', [
            'id' => $this->tech->id,
            'phone' => '+31612345678',
            'vehicle_plate' => 'AZ-202-TC',
            'department' => 'Installation',
        ]);
    }

    public function test_update_notification_preferences(): void
    {
        $this->actingAsTech();

        $this->post(route('technician.profile.notifications'), [
            'appointments' => 1,
            'schedule_changes' => 0,
            'project_updates' => 1,
            'admin_messages' => 0,
            'weather_alerts' => 1,
        ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $prefs = User::find($this->tech->id)->notification_preferences;
        $this->assertIsArray($prefs);
        $this->assertTrue((bool) $prefs['appointments']);
        $this->assertFalse((bool) $prefs['schedule_changes']);
    }

    public function test_change_password_with_valid_current_password(): void
    {
        $this->actingAsTech();

        $this->post(route('technician.profile.password'), [
            'current_password' => 'secret123',
            'new_password' => 'new-secret-456',
            'new_password_confirmation' => 'new-secret-456',
        ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('new-secret-456', User::find($this->tech->id)->password));
    }

    public function test_change_password_rejects_wrong_current_password(): void
    {
        $this->actingAsTech();

        $this->post(route('technician.profile.password'), [
            'current_password' => 'wrong-password',
            'new_password' => 'new-secret-456',
            'new_password_confirmation' => 'new-secret-456',
        ])
            ->assertStatus(422)
            ->assertJson(['success' => false]);
    }

    public function test_regenerate_token_creates_new_token(): void
    {
        $this->actingAsTech();

        $this->post(route('technician.profile.token'))
            ->assertOk()
            ->assertJsonStructure(['success', 'token'])
            ->assertJsonPath('success', true);

        $token = User::find($this->tech->id)->api_token;
        $this->assertNotNull($token);
        $this->assertStringStartsWith('az_tech_', $token);
    }
}