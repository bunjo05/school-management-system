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
                    <h1 class="text-3xl font-bold mb-6 text-center text-indigo-600">Students Dashboard</h1>

                    <!-- Student Cards -->
                    <div class="grid lg:grid-cols-2 gap-6">
                        @if (!empty($students) && is_iterable($students))
                            @foreach ($students as $student)
                                <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-all">
                                    <h2 class="text-2xl font-semibold text-indigo-600 mb-4">
                                        {{ $student->fName }} {{ $student->lName }}
                                    </h2>

                                    <h3 class="text-lg font-semibold text-gray-800">Class</h3>
                                    @if (!empty($student->classes) && is_iterable($student->classes))
                                        @foreach ($student->classes as $class)
                                            <p>{{ $class->name }}</p>
                                        @endforeach
                                    @else
                                        <p class="text-gray-500">No class assigned.</p>
                                    @endif

                                    <!-- Performance Button -->
                                <a href="{{ route('performance', ['student' => $student->id]) }}"
                                    target="_blank"
                                    class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition-colors block text-center">
                                    View Child's Performance
                                </a>

                                <!-- View School Fees Button -->
                                <a href="{{ route('page', ['student' => $student->id]) }}"
                                    target="_blank"
                                    class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition-colors block text-center">
                                    View School Fees
                                </a>

                                <!-- View Circulars Button -->
                                <a href="{{ route('circular.index', ['student' => $student->id]) }}"
                                    target="_blank"
                                    class="mt-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition-colors block text-center">
                                    View Circulars
                                </a>


                                    <!-- Attendance Display -->
                                    <div class="mt-[20px]">
                                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Attendance Calendar</h3>
                                        <div id="attendance-calendar-{{ $student->id }}" class="rounded-lg p-2"></div>
                                    </div>

                                </div>
                            @endforeach
                        @else
                            <p class="text-center text-gray-600">No students found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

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
