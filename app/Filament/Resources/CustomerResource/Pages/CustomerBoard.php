<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\Filament\Resources\CustomerResource;
use App\Models\Conversation;
use App\Models\Customer;
use App\Models\CrmActivity;
use App\Models\CrmStage;
use App\Services\Integrations\ChannelDispatcher;
use App\Services\Integrations\ConversationMatcher;
use App\Services\Integrations\WhatsAppService;
use App\Support\CustomerLifecycle;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CustomerBoard extends Page
{
    protected static string $resource = CustomerResource::class;

    protected static string $view = 'filament.resources.customer-resource.pages.customer-board';

    // the pipeline needs the whole screen width
    protected ?string $maxContentWidth = 'full';

    public ?int $selectedCustomerId = null;

    public ?int $activeConversationId = null;

    public string $chatBody = '';

    public function getTitle(): string
    {
        return 'CRM';
    }

    public static function getNavigationLabel(): string
    {
        return 'CRM';
    }

    public static function getNavigationBadge(): ?string
    {
        return \App\Filament\Support\NavigationBadge::remember(\App\Models\Customer::class, static::class, function () {
            return Customer::notArchived()->count() ?: null;
        });
    }

    public static function shouldRegisterNavigation(array $parameters = []): bool
    {
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('newStage')
                ->label(admin_t('New stage'))
                ->icon('heroicon-o-plus-circle')
                ->color('gray')
                ->form([
                    Forms\Components\TextInput::make('name')
                        ->label(admin_t('Stage name'))
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Select::make('color')
                        ->label(admin_t('Color'))
                        ->default('#9ca3af')
                        ->options([
                            '#9ca3af' => admin_t('Gray'),
                            '#60a5fa' => admin_t('Blue'),
                            '#8b5cf6' => admin_t('Purple'),
                            '#f59e0b' => admin_t('Amber'),
                            '#f97316' => admin_t('Orange'),
                            '#10b981' => admin_t('Green'),
                            '#ef4444' => admin_t('Red'),
                            '#14b8a6' => admin_t('Teal'),
                            '#ec4899' => admin_t('Pink'),
                            '#0ea5e9' => admin_t('Sky'),
                        ]),
                    Forms\Components\Textarea::make('description')
                        ->label(admin_t('Description'))
                        ->rows(2),
                ])
                ->action(function (array $data): void {
                    CrmStage::create([
                        'name' => $data['name'],
                        'color' => $data['color'] ?? '#9ca3af',
                        'description' => $data['description'] ?? null,
                        'sort_order' => (int) CrmStage::max('sort_order') + 1,
                        'is_active' => true,
                    ]);

                    Notification::make()
                        ->title(admin_t('Stage created'))
                        ->success()
                        ->send();
                }),
            Actions\Action::make('newCustomer')
                ->label(admin_t('New customer'))
                ->icon('heroicon-o-user-plus')
                ->color('primary')
                ->modalWidth('3xl')
                ->form([
                    Forms\Components\Grid::make(['default' => 1, 'sm' => 2])
                        ->schema([
                            ...CustomerResource::contactFields(),
                            Forms\Components\TextInput::make('city')->label(admin_t('City'))->maxLength(255),
                            Forms\Components\TextInput::make('country')->label(admin_t('Country'))->maxLength(255),
                        ]),
                    Forms\Components\Grid::make(['default' => 1, 'sm' => 3])->schema([
                    Forms\Components\Select::make('crm_stage_id')
                        ->label(admin_t('Stage'))
                        ->options(fn () => CrmStage::orderBy('sort_order')->pluck('name', 'id')->all())
                        ->default(fn () => CrmStage::orderBy('sort_order')->value('id'))
                        ->required(),
                    Forms\Components\Select::make('assigned_to')
                        ->label(admin_t('Assigned to'))
                        ->options(fn () => \App\Models\User::orderBy('name')->pluck('name', 'id')->all())
                        ->searchable()
                        ->preload()
                        ->nullable(),
                    Forms\Components\Select::make('priority')
                        ->label(admin_t('Priority'))
                        ->options([
                            'high' => admin_t('High'),
                            'medium' => admin_t('Medium'),
                            'low' => admin_t('Low'),
                        ])
                        ->default('medium'),
                    ]),
                ])
                ->action(function (array $data): void {
                    $customer = Customer::create($data + [
                        'status' => 'active',
                        'lifecycle_stage' => 'lead',
                    ]);

                    Notification::make()
                        ->title(admin_t('Customer created'))
                        ->success()
                        ->send();

                    $this->openChat($customer->id);
                }),
            ...$this->activityActions(),
            Actions\Action::make('table')
                ->label(__('admin.resources.customers.table'))
                ->icon('heroicon-o-list-bullet')
                ->color('gray')
                ->url(CustomerResource::getUrl('index')),
        ];
    }

    public function stages(): array
    {
        $stages = [];
        $counts = Customer::notArchived()->selectRaw('crm_stage_id, COUNT(*) as total')->groupBy('crm_stage_id')->pluck('total', 'crm_stage_id');

        foreach (CrmStage::orderBy('sort_order')->orderBy('id')->get() as $stage) {
            $stages[] = [
                'id' => $stage->id,
                'key' => 'stage-' . $stage->id,
                // built-in stage names are translated; names typed by the team are shown as typed
                'name' => admin_t($stage->name),
                'color' => $stage->color,
                'description' => $stage->description,
                'count' => (int) ($counts[$stage->id] ?? 0),
            ];
        }

        return $stages;
    }

    public function customers(): Collection
    {
        return Customer::query()
            ->notArchived()
            ->with(['assignedTo', 'crmStage', 'conversations.messages', 'quotes'])
            ->withSum('orders', 'total')
            ->withSum('quotes', 'total')
            ->withCount(['crmActivities as pending_activities_count' => fn ($q) => $q->whereNull('completed_at')])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Customer $customer): array => $this->cardData($customer));
    }

    /** Totals for the summary bar, from the cards already loaded (no extra queries). */
    public function summary(Collection $cards): array
    {
        return [
            'customers' => $cards->count(),
            'value' => $cards->sum('value_raw'),
            'unread' => $cards->sum('unread_count'),
            'activities' => $cards->sum('pending_activities'),
            'high' => $cards->where('priority', 'high')->count(),
        ];
    }

    protected function cardData(Customer $customer): array
    {
        $priority = $customer->priority ?? 'medium';
        $priorityColor = CustomerLifecycle::priorityColor($priority);
        $assigned = $customer->assignedTo;

        $latestConversation = $customer->conversations->sortByDesc('updated_at')->first();
        $latestMessage = $latestConversation?->messages->sortByDesc('created_at')->first();
        $unreadCount = $customer->conversations->sum(
            fn ($conversation) => $conversation->messages->where('direction', 'inbound')->where('status', '!=', 'read')->count()
        );

        return [
            'id' => $customer->id,
            'name' => $customer->company_name ?: $customer->contact_name ?: $customer->email,
            'contact' => $customer->contact_name,
            'stage_id' => $customer->crm_stage_id,
            'stage' => $customer->crm_stage_id ? 'stage-' . $customer->crm_stage_id : 'stage-0',
            'stage_label' => $customer->crmStage?->name ?? __('admin.resources.customers.no_stage'),
            'priority' => $priority,
            'priority_label' => CustomerLifecycle::priorityLabelFor($priority),
            'priority_color' => $priorityColor,
            'priority_bg' => CustomerLifecycle::rgba($priorityColor, 0.12),
            'priority_border' => CustomerLifecycle::rgba($priorityColor, 0.4),
            'value' => CustomerLifecycle::formatValue($customer),
            'assigned_name' => $assigned?->name,
            'assigned_avatar' => $assigned?->avatar,
            'edit_url' => CustomerResource::getUrl('edit', ['record' => $customer]),
            'quote_create_url' => \App\Filament\Resources\QuoteResource::getUrl('create') . '?customer_id=' . $customer->id,
            'appointment_create_url' => \App\Filament\Resources\AppointmentResource::getUrl('create') . '?customer_id=' . $customer->id,
            'channel' => $latestConversation?->channel,
            'channel_label' => $this->channelLabel($latestConversation?->channel),
            'last_message' => $latestMessage?->body,
            'last_message_at' => $latestMessage?->created_at,
            'messages_count' => $latestConversation?->messages->count(),
            'unread_count' => $unreadCount,
            'pending_activities' => (int) $customer->pending_activities_count,
            'value_raw' => CustomerLifecycle::customerValue($customer),
            'initials' => Str::upper(Str::substr($customer->contact_name ?: $customer->company_name ?: '?', 0, 1) . Str::substr(Str::afterLast(trim($customer->contact_name ?: $customer->company_name ?: ''), ' '), 0, 1)),
            'search' => Str::lower(implode(' ', array_filter([$customer->company_name, $customer->contact_name, $customer->email, $customer->mobile, $customer->city]))),
            'quotes' => $customer->quotes->map(fn ($quote) => [
                'id' => $quote->id,
                'number' => $quote->quote_number,
                'status' => $quote->status,
                'total' => $quote->total,
                'width' => $quote->configurator_data['width'] ?? null,
                'depth' => $quote->configurator_data['depth'] ?? null,
                'area' => $quote->configurator_data['area'] ?? null,
                'selections' => $quote->configurator_data['selections'] ?? [],
                'view_url' => \App\Filament\Resources\QuoteResource::getUrl('view', ['record' => $quote]),
            ])->toArray(),
        ];
    }

    protected function activityActions(): array
    {
        return [
            Actions\Action::make('addActivity')
                ->label(admin_t('Add activity'))
                ->icon('heroicon-o-clipboard-document-list')
                ->color('primary')
                ->form([
                    Forms\Components\Select::make('type')
                        ->label(admin_t('Type'))
                        ->options(CrmActivity::TYPES)
                        ->default('note')
                        ->required(),
                    Forms\Components\TextInput::make('title')
                        ->label(admin_t('Title'))
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Textarea::make('notes')
                        ->label(admin_t('Notes'))
                        ->rows(3),
                    Forms\Components\Select::make('quote_id')
                        ->label(admin_t('Related quote'))
                        ->options(fn () => $this->activityCustomerQuotes())
                        ->searchable()
                        ->nullable(),
                    Forms\Components\DateTimePicker::make('due_at')
                        ->label(admin_t('Due at'))
                        ->seconds(false)
                        ->nullable(),
                ])
                ->action(function (array $data): void {
                    $data['customer_id'] ??= $this->selectedCustomerId;
                    $data['user_id'] = auth()->id();

                    if (empty($data['customer_id'])) {
                        Notification::make()
                            ->title(admin_t('Customer is required'))
                            ->danger()
                            ->send();

                        return;
                    }

                    CrmActivity::create($data);

                    Notification::make()
                        ->title(admin_t('Activity added'))
                        ->success()
                        ->send();
                }),
        ];
    }

    protected function activityCustomerQuotes(): array
    {
        $customerId = $this->selectedCustomerId;

        if (! $customerId) {
            return [];
        }

        return \App\Models\Quote::where('customer_id', $customerId)
            ->orderByDesc('created_at')
            ->pluck('quote_number', 'id')
            ->all();
    }

    public function openActivityFor(int $customerId): void
    {
        $this->mountAction('addActivity');
    }

    public function completeActivity(int $activityId): void
    {
        $activity = CrmActivity::find($activityId);

        if (! $activity) {
            return;
        }

        $activity->update(['completed_at' => now()]);

        Notification::make()
            ->title(admin_t('Activity completed'))
            ->success()
            ->send();
    }

    public function reopenActivity(int $activityId): void
    {
        $activity = CrmActivity::find($activityId);

        if (! $activity) {
            return;
        }

        $activity->update(['completed_at' => null]);
    }

    public function getCustomerActivitiesProperty(): Collection
    {
        if (! $this->selectedCustomerId) {
            return collect();
        }

        return CrmActivity::where('customer_id', $this->selectedCustomerId)
            ->with(['stage', 'user', 'quote'])
            ->orderByDesc('completed_at')
            ->orderByDesc('created_at')
            ->get();
    }

    protected function channelLabel(?string $channel): string
    {
        return match ($channel) {
            'whatsapp' => __('admin.conversations.whatsapp'),
            'facebook' => __('admin.conversations.messenger'),
            'email' => __('admin.conversations.email'),
            'web' => __('admin.conversations.web'),
            default => __('admin.conversations.no_channel'),
        };
    }

    public function moveStage(int $customerId, string $stage): void
    {
        $stageId = (int) str_replace('stage-', '', $stage);

        $crmStage = $stageId > 0 ? CrmStage::find($stageId) : null;

        if (! $crmStage) {
            return;
        }

        $customer = Customer::find($customerId);

        if (! $customer || $customer->crm_stage_id === $crmStage->id) {
            return;
        }

        $fromStage = $customer->crmStage?->name;
        $customer->update(['crm_stage_id' => $crmStage->id]);

        CrmActivity::create([
            'customer_id' => $customer->id,
            'crm_stage_id' => $crmStage->id,
            'type' => 'note',
            'title' => 'Stage moved from ' . ($fromStage ?? '—') . ' to ' . $crmStage->name,
            'user_id' => auth()->id(),
        ]);

        Notification::make()
            ->title(admin_t('Moved to') . ' ' . $crmStage->name)
            ->success()
            ->send();
    }

    public function reorderStage(int $stageId, string $direction): void
    {
        $stage = CrmStage::find($stageId);

        if (! $stage) {
            return;
        }

        $currentOrder = (int) $stage->sort_order;

        $neighbour = CrmStage::query()
            ->when(
                $direction === 'up',
                fn ($q) => $q->where('sort_order', '<', $currentOrder)->orderByDesc('sort_order'),
                fn ($q) => $q->where('sort_order', '>', $currentOrder)->orderBy('sort_order'),
            )
            ->first();

        if (! $neighbour) {
            return;
        }

        $neighbourOrder = (int) $neighbour->sort_order;

        $stage->update(['sort_order' => $neighbourOrder]);
        $neighbour->update(['sort_order' => $currentOrder]);
    }

    /** Customers are archived (never deleted) from the board; their records are kept. */
    public function archiveCustomer(int $customerId): void
    {
        $customer = Customer::find($customerId);
        if (! $customer) {
            return;
        }

        $customer->archive();
        if ($this->selectedCustomerId === $customerId) {
            $this->closeChat();
        }

        Notification::make()->title(admin_t('Customer archived'))->success()->send();
    }

    public function deleteStage(int $stageId): void
    {
        $stage = CrmStage::find($stageId);

        if (! $stage) {
            return;
        }

        Customer::where('crm_stage_id', $stage->id)->update(['crm_stage_id' => null]);
        $stage->delete();

        Notification::make()
            ->title(admin_t('Stage removed'))
            ->success()
            ->send();
    }

    public function openChat(int $customerId): void
    {
        $customer = Customer::find($customerId);
        if (! $customer) {
            return;
        }

        $this->selectedCustomerId = $customerId;
        $this->activeConversationId = $customer->conversations()->latest('updated_at')->value('id');
        $this->chatBody = '';

        $this->dispatch('chat-updated');
    }

    public function closeChat(): void
    {
        $this->selectedCustomerId = null;
        $this->activeConversationId = null;
        $this->chatBody = '';
    }

    public function selectConversation(int $conversationId): void
    {
        $conversation = Conversation::find($conversationId);
        if (! $conversation || $conversation->customer_id !== $this->selectedCustomerId) {
            return;
        }

        $this->activeConversationId = $conversation->id;
        $this->dispatch('chat-updated');
    }

    public function markConversationRead(int $conversationId = null): void
    {
        $conversationId ??= $this->activeConversationId;

        $conversation = $conversationId ? Conversation::find($conversationId) : null;
        if (! $conversation || $conversation->customer_id !== $this->selectedCustomerId) {
            return;
        }

        $conversation->messages()
            ->where('direction', 'inbound')
            ->where('status', '!=', 'read')
            ->update(['status' => 'read']);

        $this->dispatch('chat-updated');
        $this->dispatch('board-refresh');
    }

    public function startConversation(string $channel): void
    {
        $customer = $this->chatCustomer;
        if (! $customer) {
            return;
        }

        $identifier = null;
        $name = $customer->company_name ?: $customer->contact_name ?: $customer->email;

        if ($channel === 'whatsapp') {
            $phone = $customer->phone ?: $customer->mobile;
            if ($phone) {
                $identifier = WhatsAppService::normalizePhone($phone);
            }
        } elseif ($channel === 'email') {
            $identifier = $customer->email;
        }

        if (! $identifier) {
            Notification::make()
                ->title(__('admin.conversations.missing_contact'))
                ->danger()
                ->send();
            return;
        }

        $conversation = Conversation::create([
            'channel' => $channel,
            'contact_identifier' => $identifier,
            'contact_name' => $name,
            'customer_id' => $customer->id,
            'status' => 'active',
            'lifecycle_stage' => $customer->lifecycle_stage ?? 'lead',
        ]);

        $this->activeConversationId = $conversation->id;
        $this->chatBody = '';
        $this->dispatch('chat-updated');
    }

    public function sendReply(): void
    {
        $conversation = Conversation::find($this->activeConversationId);
        if (! $conversation) {
            return;
        }

        $result = app(ChannelDispatcher::class)->send($conversation, $this->chatBody, auth()->id());

        if ($result['success']) {
            $this->chatBody = '';
            Notification::make()
                ->title(__('admin.conversations.reply_sent'))
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title(__('admin.conversations.' . ($result['message'] ?? 'reply_failed')))
                ->danger()
                ->send();
        }

        $this->dispatch('chat-updated');
    }

    public function getChatCustomerProperty(): ?Customer
    {
        return $this->selectedCustomerId ? Customer::find($this->selectedCustomerId) : null;
    }

    public function getChatCustomerDetailProperty(): array
    {
        $customer = $this->chatCustomer;

        if (! $customer) {
            return [];
        }

        $priority = $customer->priority ?? 'medium';
        $priorityColor = CustomerLifecycle::priorityColor($priority);

        return [
            'id' => $customer->id,
            'name' => $customer->company_name ?: $customer->contact_name ?: $customer->email,
            'contact_name' => $customer->contact_name,
            'company_name' => $customer->company_name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'mobile' => $customer->mobile,
            'city' => $customer->city,
            'country' => $customer->country,
            'address' => $customer->address,
            'vat' => $customer->vat_number,
            'currency' => $customer->currency,
            'language' => $customer->language,
            'stage' => $customer->lifecycle_stage,
            'stage_label' => $customer->crmStage?->name ?? __('admin.resources.customers.no_stage'),
            'stage_id' => $customer->crm_stage_id,
            'priority' => $priority,
            'priority_label' => CustomerLifecycle::priorityLabelFor($priority),
            'priority_color' => $priorityColor,
            'priority_bg' => CustomerLifecycle::rgba($priorityColor, 0.12),
            'priority_border' => CustomerLifecycle::rgba($priorityColor, 0.4),
            'value' => CustomerLifecycle::formatValue($customer),
            'edit_url' => CustomerResource::getUrl('edit', ['record' => $customer]),
            'quote_create_url' => \App\Filament\Resources\QuoteResource::getUrl('create') . '?customer_id=' . $customer->id,
            'appointment_create_url' => \App\Filament\Resources\AppointmentResource::getUrl('create') . '?customer_id=' . $customer->id,
            'assigned_name' => $customer->assignedTo?->name,
            'records' => $this->customerRecords($customer),
            'quotes' => $customer->quotes()->with('items')->latest()->get()->map(fn ($quote) => [
                'id' => $quote->id,
                'number' => $quote->quote_number,
                'status' => $quote->status,
                'total' => $quote->total,
                'width' => $quote->configurator_data['width'] ?? null,
                'depth' => $quote->configurator_data['depth'] ?? null,
                'area' => $quote->configurator_data['area'] ?? null,
                'base_price' => $quote->configurator_data['base_price'] ?? null,
                'options_adjustment' => $quote->configurator_data['options_adjustment'] ?? null,
                'selections' => $quote->configurator_data['selections'] ?? [],
                'view_url' => \App\Filament\Resources\QuoteResource::getUrl('view', ['record' => $quote]),
            ])->toArray(),
        ];
    }

    protected function customerRecords(Customer $customer): array
    {
        return [
            'quotes' => $customer->quotes()->count(),
            'orders' => $customer->orders()->count(),
            'invoices' => \App\Models\Invoice::where('customer_id', $customer->id)->count(),
            'projects' => $customer->projects()->count(),
            'appointments' => $customer->appointments()->count(),
            'measurements' => \App\Models\Measurement::where('customer_id', $customer->id)->count(),
            'warranty_claims' => $customer->warrantyClaims()->count(),
            'pdf_submissions' => \App\Models\PdfSubmission::where('customer_id', $customer->id)->count(),
            'contact_messages' => $customer->contactMessages()->count(),
            'activities' => $customer->crmActivities()->count(),
        ];
    }

    public function getChatConversationsProperty(): Collection
    {
        if (! $this->selectedCustomerId) {
            return collect();
        }

        return Conversation::query()
            ->where('customer_id', $this->selectedCustomerId)
            ->withCount('messages')
            ->latest('updated_at')
            ->get()
            ->map(function (Conversation $conversation): array {
                $unread = $conversation->messages()
                    ->where('direction', 'inbound')
                    ->where('status', '!=', 'read')
                    ->count();

                return [
                    'id' => $conversation->id,
                    'channel' => $conversation->channel,
                    'channel_label' => $this->channelLabel($conversation->channel),
                    'contact_identifier' => $conversation->contact_identifier,
                    'status' => $conversation->status,
                    'messages_count' => $conversation->messages_count,
                    'unread_count' => $unread,
                    'last_activity' => $conversation->updated_at,
                ];
            });
    }

    public function getChatThreadProperty(): Collection
    {
        if (! $this->activeConversationId) {
            return collect();
        }

        return \App\Models\Message::query()
            ->where('conversation_id', $this->activeConversationId)
            ->orderBy('created_at')
            ->get();
    }
}
