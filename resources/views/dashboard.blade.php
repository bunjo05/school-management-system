<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="text-gray-900">
                    <h1 class="text-3xl font-semibold mb-6 text-center text-indigo-600">Students Dashboard</h1>

                    <!-- Loop through Students -->
                    <div class="grid grid-auto-fit gap-6">
                        @foreach ($students as $student)
                            <div class="bg-white p-6 rounded-lg shadow-lg transition-all hover:shadow-xl">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-2xl font-semibold text-indigo-600">{{ $student->fName }} {{ $student->lName }}</h2>
                                    {{-- <span class="text-sm text-gray-500">{{ $student->created_at->diffForHumans() }}</span> --}}
                                </div>

                                <!-- Loop through Classes -->
                                @foreach ($student->classes as $class)
                                    <div class="mt-4">
                                        <h3 class="text-lg font-semibold text-gray-800">{{ $class->name }}</h3>

                                        <!-- Class Sections -->
                                        <div class="mt-2">
                                            <strong class="text-gray-600">Sections:</strong>
                                            <ul class="list-disc pl-5 space-y-1 text-gray-700">
                                                @foreach ($class->sections as $section)
                                                    <li>{{ $section->name }}</li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <!-- Subjects for the Class -->
                                        <div class="mt-4">
                                            <strong class="text-gray-600">Subjects:</strong>
                                            <ul class="list-disc pl-5 space-y-1 text-gray-700">
                                                @foreach ($class->subjects as $subject)
                                                    <li>{{ $subject->name }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Attendance Calendar -->
                                <div class="mt-6">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Attendance Calendar</h3>
                                    <div id="attendance-calendar-{{ $student->id }}" class="border rounded-lg shadow-md p-4"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include FullCalendar Library -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @foreach ($students as $student)
                var calendarEl = document.getElementById('attendance-calendar-{{ $student->id }}');
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    events: [
                        @foreach ($student->attendances as $attendance)
                            {
                                title: "{{ $attendance->status }}",
                                start: "{{ $attendance->date }}",
                                color: "{{ $attendance->status === 'Present' ? '#28a745' : '#dc3545' }}",
                            },
                        @endforeach
                    ],
                });
                calendar.render();
            @endforeach
        });
    </script>
</x-app-layout>
