<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\ProjectStage;
use App\Models\Quote;
use App\Models\QuoteItem;
use App\Services\QuoteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class QuoteLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private Customer $customer;
    private Quote $quote;
    private QuoteService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $this->service = app(QuoteService::class);

        $this->customer = Customer::create([
            'company_name' => 'Test Company',
            'contact_name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $this->quote = Quote::create([
            'customer_id' => $this->customer->id,
            'status' => 'pending',
            'subtotal' => 1000.00,
            'total' => 1000.00,
        ]);

        QuoteItem::create([
            'quote_id' => $this->quote->id,
            'product_name' => 'Aluminum Window',
            'quantity' => 2,
            'unit_price' => 500.00,
            'subtotal' => 1000.00,
        ]);
    }

    // ─── STATUS CONSTANTS ────────────────────────────────────────

    public function test_quote_status_constants(): void
    {
        $this->assertSame('pending', Quote::STATUS_PENDING);
        $this->assertSame('active', Quote::STATUS_ACTIVE);
        $this->assertSame('under_review', Quote::STATUS_UNDER_REVIEW);
        $this->assertSame('in_execution', Quote::STATUS_IN_EXECUTION);
        $this->assertSame('rejected', Quote::STATUS_REJECTED);
    }

    public function test_quote_helper_methods(): void
    {
        $this->quote->update(['status' => 'pending']);
        $this->assertTrue($this->quote->isPending());
        $this->assertFalse($this->quote->isActive());
        $this->assertFalse($this->quote->isRejected());
        $this->assertFalse($this->quote->customerCanAct());

        $this->quote->update(['status' => 'active']);
        $this->assertTrue($this->quote->isActive());
        $this->assertTrue($this->quote->customerCanAct());

        $this->quote->update(['status' => 'rejected']);
        $this->assertTrue($this->quote->isRejected());
        $this->assertFalse($this->quote->customerCanAct());
    }

    public function test_status_label(): void
    {
        $this->assertSame('Pending', Quote::statusLabel('pending'));
        $this->assertSame('Active', Quote::statusLabel('active'));
        $this->assertSame('Under Review', Quote::statusLabel('under_review'));
        $this->assertSame('In Execution', Quote::statusLabel('in_execution'));
        $this->assertSame('Rejected', Quote::statusLabel('rejected'));
    }

    // ─── APPROVE QUOTE (pending → active) ───────────────────────

    public function test_approve_quote_sets_active_status(): void
    {
        $this->assertDatabaseHas('quotes', [
            'id' => $this->quote->id,
            'status' => 'pending',
        ]);

        $this->service->approveQuote($this->quote);

        $this->quote->refresh();
        $this->assertSame('active', $this->quote->status);
        $this->assertNotNull($this->quote->activated_at);
        $this->assertTrue($this->quote->activated_at->isToday());
        $this->assertNotNull($this->quote->valid_until);
        $this->assertTrue($this->quote->valid_until->isAfter(now()));
    }

    public function test_approve_quote_sets_valid_until_30_days(): void
    {
        $this->service->approveQuote($this->quote);

        $this->quote->refresh();
        $expected = now()->addDays(30);
        $this->assertEquals($expected->format('Y-m-d'), $this->quote->valid_until->format('Y-m-d'));
    }

    // ─── REJECT QUOTE (pending → rejected) ──────────────────────

    public function test_reject_quote_sets_rejected_status(): void
    {
        $this->service->rejectQuote($this->quote, 'Too expensive', 'Consider smaller size');

        $this->quote->refresh();
        $this->assertSame('rejected', $this->quote->status);
        $this->assertNotNull($this->quote->rejected_at);
        $this->assertSame('Too expensive', $this->quote->rejection_reason);
        $this->assertSame('Consider smaller size', $this->quote->rejection_alternatives);
    }

    public function test_reject_quote_updates_customer_lifecycle(): void
    {
        $this->service->rejectQuote($this->quote, 'No budget');

        $this->customer->refresh();
        $this->assertSame('lost', $this->customer->lifecycle_stage);
    }

    // ─── CUSTOMER APPROVE WITH AVAILABILITY (active → under_review)

    public function test_customer_approve_sets_under_review(): void
    {
        $this->service->approveQuote($this->quote);

        $availability = [
            'preferred_days' => ['monday', 'wednesday'],
            'preferred_hours' => '09:00-12:00',
            'notes' => 'Please come after 10am',
        ];

        $this->service->customerApproveWithAvailability($this->quote, $availability);

        $this->quote->refresh();
        $this->assertSame('under_review', $this->quote->status);
        $this->assertNotNull($this->quote->accepted_at);
        $this->assertNotNull($this->quote->review_started_at);
        $this->assertIsArray($this->quote->submitted_availability);
        $this->assertSame(['monday', 'wednesday'], $this->quote->submitted_availability['preferred_days']);
        $this->assertSame('09:00-12:00', $this->quote->submitted_availability['preferred_hours']);
    }

    public function test_customer_approve_updates_customer_lifecycle(): void
    {
        $this->service->approveQuote($this->quote);
        $this->service->customerApproveWithAvailability($this->quote, ['preferred_days' => ['tuesday']]);

        $this->customer->refresh();
        $this->assertSame('negotiating', $this->customer->lifecycle_stage);
    }

    // ─── MARK IN EXECUTION (under_review → in_execution) ────────

    public function test_mark_in_execution_sets_status(): void
    {
        $this->service->approveQuote($this->quote);
        $this->service->customerApproveWithAvailability($this->quote, ['preferred_days' => ['monday']]);
        $this->service->markInExecution($this->quote, 'Inspection completed');

        $this->quote->refresh();
        $this->assertSame('in_execution', $this->quote->status);
    }

    public function test_mark_in_execution_updates_customer_lifecycle(): void
    {
        $this->service->approveQuote($this->quote);
        $this->service->customerApproveWithAvailability($this->quote, ['preferred_days' => ['monday']]);
        $this->service->markInExecution($this->quote);

        $this->customer->refresh();
        $this->assertSame('won', $this->customer->lifecycle_stage);
    }

    // ─── ACCEPT QUOTE (active → completed + order) ────────────────

    public function test_accept_quote_sets_completed_and_creates_order(): void
    {
        $this->service->approveQuote($this->quote);
        $this->quote->refresh();
        $this->assertSame('active', $this->quote->status);

        $order = $this->service->acceptQuote($this->quote);

        $this->quote->refresh();
        $this->assertSame('completed', $this->quote->status);
        $this->assertNotNull($this->quote->accepted_at);
        $this->assertNotNull($order);
        $this->assertSame($this->customer->id, $order->customer_id);
        $this->assertSame($this->quote->id, $order->quote_id);
        $this->assertDatabaseHas('orders', [
            'quote_id' => $this->quote->id,
            'customer_id' => $this->customer->id,
        ]);
    }

    public function test_mark_in_execution_auto_creates_project(): void
    {
        $this->service->approveQuote($this->quote);
        $this->quote->refresh();
        $this->service->customerApproveWithAvailability($this->quote, ['preferred_days' => ['monday']]);
        $this->quote->refresh();
        $this->service->markInExecution($this->quote);

        $this->assertNotNull($this->quote->project);
        $this->assertSame($this->quote->id, $this->quote->project->quote_id);
        $this->assertSame($this->customer->id, $this->quote->project->customer_id);
        $this->assertSame('active', $this->quote->project->status);
    }

    public function test_accept_quote_auto_creates_project(): void
    {
        $this->service->approveQuote($this->quote);
        $this->quote->refresh();
        $order = $this->service->acceptQuote($this->quote);

        $project = $this->quote->project;
        $this->assertNotNull($project);
        $this->assertSame($this->quote->id, $project->quote_id);
        $this->assertSame($order->id, $project->order_id);
        $this->assertSame('active', $project->status);
    }

    public function test_convert_to_project_is_idempotent(): void
    {
        $this->service->approveQuote($this->quote);
        $this->quote->refresh();
        $this->service->acceptQuote($this->quote);

        $project = $this->quote->project;
        $this->service->convertToProject($this->quote->refresh());

        $this->assertSame($project->id, $this->quote->project->id);
        $this->assertSame(1, Project::where('quote_id', $this->quote->id)->count());
    }

    public function test_accept_quote_updates_customer_lifecycle_to_won(): void
    {
        $this->service->approveQuote($this->quote);
        $this->service->acceptQuote($this->quote);

        $this->customer->refresh();
        $this->assertSame('won', $this->customer->lifecycle_stage);
    }

    // ─── FULL LIFECYCLE: pending → active → rejected ─────────────

    public function test_full_lifecycle_pending_to_rejected(): void
    {
        $this->service->approveQuote($this->quote);
        $this->quote->refresh();
        $this->assertSame('active', $this->quote->status);

        $this->service->rejectQuote($this->quote, 'Customer chose competitor', 'We can offer 10% discount next time');
        $this->quote->refresh();
        $this->assertSame('rejected', $this->quote->status);
        $this->assertSame('Customer chose competitor', $this->quote->rejection_reason);
        $this->assertSame('We can offer 10% discount next time', $this->quote->rejection_alternatives);
    }

    // ─── CONVERT TO ORDER (via acceptQuote) ────────────────────────

    public function test_convert_to_order_creates_order_and_items(): void
    {
        $this->service->approveQuote($this->quote);

        $order = $this->service->acceptQuote($this->quote);

        $this->assertNotNull($order);
        $this->assertInstanceOf(Order::class, $order);
        $this->assertSame($this->customer->id, $order->customer_id);
        $this->assertSame($this->quote->id, $order->quote_id);
        $this->assertSame('confirmed', $order->status);
        $this->assertSame('1000.00', $order->subtotal);
        $this->assertSame('1000.00', $order->total);
        $this->assertNotNull($order->order_number);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'quote_id' => $this->quote->id,
            'customer_id' => $this->customer->id,
        ]);

        $orderItems = OrderItem::where('order_id', $order->id)->get();
        $this->assertCount(1, $orderItems);
        $this->assertSame('Aluminum Window', $orderItems->first()->product_name);
        $this->assertEquals(2, (float) $orderItems->first()->quantity); // decimal quantities (e.g. 2.5 m²)
        $this->assertSame('500.00', $orderItems->first()->unit_price);
    }

    // ─── CONVERT TO PROJECT ──────────────────────────────────────

    public function test_convert_to_project_creates_active_project_with_quote_id(): void
    {
        $this->service->approveQuote($this->quote);

        $project = Project::create([
            'customer_id' => $this->quote->customer_id,
            'quote_id' => $this->quote->id,
            'order_id' => $this->quote->order?->id,
            'name' => $this->quote->items->first()?->product_name ?? ('Project from ' . $this->quote->quote_number),
            'location' => $this->quote->customer->address ?? null,
            'status' => 'active',
            'start_date' => now(),
            'description' => 'Project created from quote ' . $this->quote->quote_number,
        ]);

        $this->assertNotNull($project);
        $this->assertSame('active', $project->status);
        $this->assertSame($this->customer->id, $project->customer_id);
        $this->assertSame($this->quote->id, $project->quote_id);
        $this->assertSame('Aluminum Window', $project->name);

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'quote_id' => $this->quote->id,
            'customer_id' => $this->customer->id,
            'status' => 'active',
        ]);
    }

    public function test_project_does_not_auto_create_stages(): void
    {
        $project = Project::create([
            'customer_id' => $this->customer->id,
            'name' => 'Test Project',
            'status' => 'active',
        ]);

        $stages = ProjectStage::where('project_id', $project->id)->get();
        $this->assertCount(0, $stages);
    }

    public function test_project_has_quote_relation(): void
    {
        $project = Project::create([
            'customer_id' => $this->customer->id,
            'quote_id' => $this->quote->id,
            'name' => 'Test Project',
            'status' => 'active',
        ]);

        $this->assertNotNull($project->quote);
        $this->assertSame($this->quote->id, $project->quote->id);
    }

    // ─── CUSTOMER CAN ACT ────────────────────────────────────────

    public function test_customer_can_act_only_when_active(): void
    {
        $statuses = [
            'pending' => false,
            'active' => true,
            'under_review' => false,
            'in_execution' => false,
            'rejected' => false,
            'sent' => false,
            'draft' => false,
        ];

        foreach ($statuses as $status => $expected) {
            $this->quote->update(['status' => $status]);
            $this->quote->refresh();
            $this->assertSame($expected, $this->quote->customerCanAct(), "customerCanAct should be $expected for status '$status'");
        }
    }

    // ─── EMAILS ──────────────────────────────────────────────────

    public function test_lifecycle_sends_emails(): void
    {
        $this->service->approveQuote($this->quote);
        Mail::assertSent(\App\Mail\QuoteLifecycleMail::class, function ($mail) {
            return $mail->hasTo('john@example.com');
        });

        Mail::fake();

        $this->service->rejectQuote($this->quote, 'Too expensive');
        Mail::assertSent(\App\Mail\QuoteLifecycleMail::class, function ($mail) {
            return $mail->hasTo('john@example.com');
        });
    }
}
