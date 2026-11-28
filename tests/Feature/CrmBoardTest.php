<?php

namespace Tests\Feature;

use App\Filament\Resources\CustomerResource\Pages\CustomerBoard;
use App\Models\CrmActivity;
use App\Models\CrmStage;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CrmBoardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // built-in stage names are translated; assert them in English
        app()->setLocale('en');
        session(['admin_locale' => 'en', 'locale' => 'en']);

        $this->actingAs(User::factory()->create(['name' => 'Admin']));

        CrmStage::query()->delete();
        CrmActivity::query()->delete();
    }

    public function test_board_page_renders(): void
    {
        $stage = CrmStage::create(['name' => 'New Lead', 'color' => '#9ca3af', 'sort_order' => 0]);

        Customer::create(['email' => 'card@test.dev', 'crm_stage_id' => $stage->id]);

        Livewire::test(CustomerBoard::class)
            ->assertSuccessful()
            ->assertSee('New Lead')
            ->assertSee('card@test.dev');
    }

    public function test_new_stage_action_creates_a_dynamic_column(): void
    {
        CrmStage::create(['name' => 'New Lead', 'color' => '#9ca3af', 'sort_order' => 0]);

        Livewire::test(CustomerBoard::class)
            ->callAction('newStage', [
                'name' => 'Site Survey',
                'color' => '#0ea5e9',
                'description' => 'On-site measurement',
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('crm_stages', ['name' => 'Site Survey', 'color' => '#0ea5e9']);
    }

    public function test_new_customer_action_creates_a_customer_in_a_stage(): void
    {
        $stage = CrmStage::create(['name' => 'New Lead', 'color' => '#9ca3af', 'sort_order' => 0]);

        Livewire::test(CustomerBoard::class)
            ->callAction('newCustomer', [
                'company_name' => 'Peak Aluminium BV',
                'contact_name' => 'Jan Jansen',
                'email' => 'jan@peak.test',
                'crm_stage_id' => $stage->id,
                'priority' => 'high',
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('customers', [
            'email' => 'jan@peak.test',
            'crm_stage_id' => $stage->id,
            'priority' => 'high',
        ]);
    }

    public function test_new_customer_rejects_duplicate_email(): void
    {
        $stage = CrmStage::create(['name' => 'New Lead', 'color' => '#9ca3af', 'sort_order' => 0]);

        Customer::create(['email' => 'taken@test.dev', 'crm_stage_id' => $stage->id]);

        Livewire::test(CustomerBoard::class)
            ->callAction('newCustomer', [
                'email' => 'taken@test.dev',
                'crm_stage_id' => $stage->id,
            ])
            ->assertHasActionErrors(['email' => 'unique']);

        $this->assertSame(1, Customer::where('email', 'taken@test.dev')->count());
    }

    public function test_move_stage_updates_the_customer_column(): void
    {
        $from = CrmStage::create(['name' => 'New Lead', 'color' => '#9ca3af', 'sort_order' => 0]);
        $to = CrmStage::create(['name' => 'Quoted', 'color' => '#f59e0b', 'sort_order' => 1]);

        $customer = Customer::create(['email' => 'move@test.dev', 'crm_stage_id' => $from->id]);

        Livewire::test(CustomerBoard::class)
            ->call('moveStage', $customer->id, 'stage-' . $to->id)
            ->assertHasNoErrors();

        $this->assertSame($to->id, $customer->fresh()->crm_stage_id);
    }

    public function test_move_stage_rejects_unknown_column(): void
    {
        $stage = CrmStage::create(['name' => 'New Lead', 'color' => '#9ca3af', 'sort_order' => 0]);
        $customer = Customer::create(['email' => 'keep@test.dev', 'crm_stage_id' => $stage->id]);

        Livewire::test(CustomerBoard::class)
            ->call('moveStage', $customer->id, 'stage-999999');

        $this->assertSame($stage->id, $customer->fresh()->crm_stage_id);
    }

    public function test_move_stage_logs_an_activity(): void
    {
        $from = CrmStage::create(['name' => 'New Lead', 'color' => '#9ca3af', 'sort_order' => 0]);
        $to = CrmStage::create(['name' => 'Won', 'color' => '#10b981', 'sort_order' => 1]);

        $customer = Customer::create(['email' => 'log@test.dev', 'crm_stage_id' => $from->id]);

        Livewire::test(CustomerBoard::class)
            ->call('moveStage', $customer->id, 'stage-' . $to->id);

        $this->assertDatabaseHas('crm_activities', [
            'customer_id' => $customer->id,
            'crm_stage_id' => $to->id,
        ]);
    }

    public function test_add_activity_action_creates_a_typed_activity(): void
    {
        $stage = CrmStage::create(['name' => 'Quoted', 'color' => '#f59e0b', 'sort_order' => 0]);
        $customer = Customer::create(['email' => 'act@test.dev', 'crm_stage_id' => $stage->id]);

        Livewire::test(CustomerBoard::class)
            ->set('selectedCustomerId', $customer->id)
            ->callAction('addActivity', [
                'type' => 'follow_up',
                'title' => 'Follow up on quote',
                'notes' => 'Call after lunch',
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('crm_activities', [
            'customer_id' => $customer->id,
            'type' => 'follow_up',
            'title' => 'Follow up on quote',
        ]);
    }

    public function test_add_activity_can_link_an_existing_quote(): void
    {
        $stage = CrmStage::create(['name' => 'Quoted', 'color' => '#f59e0b', 'sort_order' => 0]);
        $customer = Customer::create(['email' => 'link@test.dev', 'crm_stage_id' => $stage->id]);
        $quote = \App\Models\Quote::create(['customer_id' => $customer->id, 'quote_number' => 'Q-1', 'status' => 'draft']);

        Livewire::test(CustomerBoard::class)
            ->set('selectedCustomerId', $customer->id)
            ->callAction('addActivity', [
                'type' => 'quote',
                'title' => 'Quote follow up',
                'quote_id' => $quote->id,
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('crm_activities', [
            'customer_id' => $customer->id,
            'quote_id' => $quote->id,
        ]);
    }

    public function test_complete_and_reopen_activity(): void
    {
        $stage = CrmStage::create(['name' => 'New Lead', 'color' => '#9ca3af', 'sort_order' => 0]);
        $customer = Customer::create(['email' => 'done@test.dev', 'crm_stage_id' => $stage->id]);

        $activity = CrmActivity::create([
            'customer_id' => $customer->id,
            'type' => 'task',
            'title' => 'Send price list',
        ]);

        Livewire::test(CustomerBoard::class)->call('completeActivity', $activity->id);
        $this->assertNotNull($activity->fresh()->completed_at);

        Livewire::test(CustomerBoard::class)->call('reopenActivity', $activity->id);
        $this->assertNull($activity->fresh()->completed_at);
    }

    public function test_delete_stage_clears_customers_instead_of_cascading(): void
    {
        $stage = CrmStage::create(['name' => 'Temp', 'color' => '#9ca3af', 'sort_order' => 0]);
        $customer = Customer::create(['email' => 'orphan@test.dev', 'crm_stage_id' => $stage->id]);

        Livewire::test(CustomerBoard::class)->call('deleteStage', $stage->id);

        $this->assertDatabaseMissing('crm_stages', ['id' => $stage->id]);
        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'crm_stage_id' => null]);
    }

    public function test_stage_order_can_be_swapped(): void
    {
        $first = CrmStage::create(['name' => 'First', 'color' => '#9ca3af', 'sort_order' => 0]);
        $second = CrmStage::create(['name' => 'Second', 'color' => '#10b981', 'sort_order' => 1]);

        Livewire::test(CustomerBoard::class)->call('reorderStage', $second->id, 'up');

        $this->assertSame(0, $second->fresh()->sort_order);
        $this->assertSame(1, $first->fresh()->sort_order);
    }

    public function test_stages_are_returned_in_dynamic_order(): void
    {
        CrmStage::create(['name' => 'Lead', 'color' => '#9ca3af', 'sort_order' => 0]);
        CrmStage::create(['name' => 'Negotiating', 'color' => '#f97316', 'sort_order' => 1]);
        CrmStage::create(['name' => 'Won', 'color' => '#10b981', 'sort_order' => 2]);

        $names = collect(Livewire::test(CustomerBoard::class)->instance()->stages())->pluck('name')->all();

        $this->assertSame(['Lead', 'Negotiating', 'Won'], $names);
    }
}