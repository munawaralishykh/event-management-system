<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Event Calendar
        </h2>
    </x-slot>

    {{-- FullCalendar CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">

    <div class="py-8 px-6 min-h-screen"
         style="background-image: url('https://i.pinimg.com/736x/d8/ad/eb/d8adeb6e643e8186a0554e646e87739e.jpg');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;">

        <div id="calendar" class="bg-white/80 shadow-lg rounded-lg p-4 max-w-5xl mx-auto"></div>
    </div>

    {{-- FullCalendar JS --}}
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // Define custom colors based on background image (teal & warm tones)
            const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                initialView: 'dayGridMonth',
                events: @json($events),
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek'
                },
                eventColor: '#14B8A6', // Teal tone for all events
                eventBackgroundColor: '#14B8A6',
                eventBorderColor: '#0F766E',
                eventTextColor: '#FFFFFF',
                eventDidMount: function(info) {
                    // Highlight reminder events differently
                    if(info.event.extendedProps.isReminder){
                        info.el.style.backgroundColor = '#F59E0B'; // Amber for reminders
                        info.el.style.borderColor = '#B45309';
                    }
                },
                height: 'auto', // adjust height dynamically
            });

            calendar.render();
        });
    </script>
</x-app-layout>
