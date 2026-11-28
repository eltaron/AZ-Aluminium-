<x-filament::widget>
    <x-filament::section>
        <x-slot name="heading">
            {{ $this->getHeading() }}
        </x-slot>

        <div x-data="calendarWidget()" x-init="init()" style="min-height: 400px;">
            <div id="calendar" style="min-height: 400px;"></div>

            <div x-show="showDetail" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;" @click.away="showDetail = false">
                <div style="background: #fff; padding: 30px; border-radius: 12px; max-width: 500px; width: 90%;">
                    <h3 style="margin: 0 0 15px; color: #1b405e;" x-text="selectedEvent.title"></h3>
                    <p><strong>Customer:</strong> <span x-text="selectedEvent.customer"></span></p>
                    <p><strong>Assigned to:</strong> <span x-text="selectedEvent.assigned_to"></span></p>
                    <p><strong>Type:</strong> <span x-text="selectedEvent.type"></span></p>
                    <button @click="showDetail = false" style="margin-top: 15px; background: #1b405e; color: #fff; padding: 10px 25px; border: none; border-radius: 8px; cursor: pointer;">Close</button>
                </div>
            </div>
        </div>

        @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
        <script>
        function calendarWidget() {
            return {
                showDetail: false,
                selectedEvent: {},
                appointments: @json($this->getAppointments()),
                init() {
                    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                        initialView: 'dayGridMonth',
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,timeGridDay'
                        },
                        events: this.appointments,
                        eventClick: (info) => {
                            this.selectedEvent = info.event.extendedProps;
                            this.selectedEvent.title = info.event.title;
                            this.showDetail = true;
                        },
                        height: 'auto',
                        locale: 'en',
                    });
                    calendar.render();
                }
            };
        }
        </script>
        @endpush
    </x-filament::section>
</x-filament::widget>
