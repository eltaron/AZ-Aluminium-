<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\AppointmentResource;
use App\Filament\Resources\OrderResource;
use App\Filament\Resources\ProjectResource;
use App\Models\Appointment;
use App\Models\Order;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;


class EditProject extends EditRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('trackingReport')
                ->label(admin_t('Tracking Report'))
                ->icon('heroicon-o-chart-bar')
                ->color('info')
                ->url(fn () => \App\Filament\Resources\ProjectResource\Pages\TrackingReport::getUrl(['record' => $this->record])),
            Actions\Action::make('createOrder')
                ->label(fn () => $this->record->order_id ? 'View Order' : 'Create Order')
                ->icon('heroicon-o-shopping-cart')
                ->color('success')
                ->action(function () {
                    $project = $this->record;
                    if ($project->order_id) {
                        $this->redirect(OrderResource::getUrl('edit', ['record' => $project->order_id]));
                        return;
                    }
                    $order = Order::create([
                        'customer_id' => $project->customer_id,
                        'status' => 'pending',
                        'total' => 0,
                    ]);
                    $project->update(['order_id' => $order->id]);
                    if ($project->customer) {
                        app(\App\Services\NotificationService::class)->customerNotice(
                            $project->customer,
                            'Order Created',
                            "A new order {$order->order_number} has been created for your project \"{$project->name}\".",
                            'order',
                            url('/customer/orders')
                        );
                    }
                    Notification::make()
                        ->title(admin_t('Order created successfully!'))
                        ->body("Order {$order->order_number} has been created and linked to this project.")
                        ->success()
                        ->send();
                    $this->redirect(OrderResource::getUrl('edit', ['record' => $order]));
                }),
            Actions\Action::make('createAppointment')
                ->label(admin_t('Create Appointment'))
                ->icon('heroicon-o-calendar')
                ->color('info')
                ->modalWidth('7xl')
                ->form([
                    Forms\Components\Select::make('type')
                        ->options(['survey' => admin_t('Survey'), 'installation' => admin_t('Installation'), 'inspection' => admin_t('Inspection'), 'maintenance' => admin_t('Maintenance')])
                        ->required(),
                    Forms\Components\DateTimePicker::make('scheduled_at')
                        ->required()
                        ->minDate(now()),
                    Forms\Components\TextInput::make('location')
                        ->maxLength(255)
                        ->reactive(),
                    Forms\Components\Hidden::make('latitude'),
                    Forms\Components\Hidden::make('longitude'),
                    Forms\Components\ViewField::make('location_map')
                        ->view('filament.components.appointments-map')
                        ->viewData(function () {
                            $appointments = Appointment::with(['customer:id,contact_name', 'assignedTo:id,name'])
                                ->whereNotNull('location')
                                ->get()
                                ->toArray();
                            return [
                                'appointments' => $appointments,
                                'initialLocation' => '',
                                'latitude' => null,
                                'longitude' => null,
                            ];
                        })
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('notes')
                        ->maxLength(5000),
                ])
                ->action(function (array $data) {
                    $project = $this->record;
                    $appointment = Appointment::create([
                        'customer_id' => $project->customer_id,
                        'order_id' => $project->order_id,
                        'type' => $data['type'],
                        'scheduled_at' => $data['scheduled_at'],
                        'location' => $data['location'] ?? $project->location,
                        'latitude' => $data['latitude'] ?? null,
                        'longitude' => $data['longitude'] ?? null,
                        'notes' => $data['notes'] ?? '',
                        'status' => 'scheduled',
                    ]);
                    if ($project->customer) {
                        app(\App\Services\NotificationService::class)->customerNotice(
                            $project->customer,
                            'Appointment Scheduled',
                            "Your " . ucfirst($data['type']) . " appointment is scheduled for {$appointment->scheduled_at->format('d M Y, H:i')}.",
                            'appointment',
                            url('/customer/appointments')
                        );
                    }
                    Notification::make()
                        ->title(admin_t('Appointment created successfully!'))
                        ->body(ucfirst($data['type']) . " appointment scheduled for {$appointment->scheduled_at->format('d M Y, H:i')}.")
                        ->success()
                        ->send();
                    $this->redirect(AppointmentResource::getUrl('edit', ['record' => $appointment]));
                }),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        foreach (['name', 'description', 'notes', 'challenge', 'solution', 'result'] as $field) {
            $raw = $this->record->getRawOriginal($field);
            if (is_null($raw) || $raw === '') continue;
            $decoded = json_decode($raw, true);
            $data[$field] = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                ? $decoded
                : ['en' => $raw];
        }
        // Specs and highlights were entered in English before they became translatable.
        return \App\Filament\Support\Translatable::fill($data, $this->record, ['technical_specs' => 'en', 'features' => 'en']);
    }
}
