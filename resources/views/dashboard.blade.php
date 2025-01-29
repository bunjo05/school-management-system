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



                        @foreach ($students as $student)
                            <div x-data="{ open: false, activeTab: 'test', performanceOpen: false, attendanceOpen: false }" class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-all">
                                <h2 class="text-2xl font-semibold text-indigo-600 mb-4">
                                    {{ $student->fName }} {{ $student->lName }}
                                </h2>

                                <h3 class="text-lg font-semibold text-gray-800">Class</h3>
                                @foreach ($student->classes as $class)
                                    <p>{{ $class->name }}</p>
                                @endforeach

                                <!-- Performance Button -->
                                <button @click="performanceOpen = true" class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition-colors">
                                    View Child's Performance
                                </button>

                                <!-- Attendance Button -->
                                <button @click="attendanceOpen = true" class="mt-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700 transition-colors">
                                    View Child's Attendance
                                </button>

                                <!-- Performance Modal -->
                                <div x-show="performanceOpen" @keydown.window.escape="performanceOpen = false" class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50" style="display: none;">
                                    <div class="bg-white rounded-lg p-6 w-full max-w-2xl relative">
                                        <div class="flex justify-between items-center mb-4">
                                            <h2 class="text-2xl font-semibold text-indigo-600">
                                                Performance - {{ $student->fName }} {{ $student->lName }}
                                            </h2>
                                            <button @click="performanceOpen = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                                        </div>

                                        <!-- Tabs for Test and Exam Marks -->
                                        <div class="flex space-x-4 mb-4">
                                            <button @click="activeTab = 'test'" :class="activeTab === 'test' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-indigo-100'" class="px-4 py-2 rounded-lg transition-colors">
                                                Test Marks
                                            </button>
                                            <button @click="activeTab = 'exam'" :class="activeTab === 'exam' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-indigo-100'" class="px-4 py-2 rounded-lg transition-colors">
                                                Exam Marks
                                            </button>
                                        </div>

                                        <!-- Test and Exam Marks Content -->
                                        <div class="mt-4">
                                            <div x-show="activeTab === 'test'" class="space-y-4">
                                                <h3 class="text-lg font-semibold text-gray-800">Test Marks</h3>
                                                @if($student->marks->where('types', 'Test')->isEmpty())
                                                    <p class="text-red-600">No test marks available for this student.</p>
                                                @else
                                                    @foreach ($student->marks->where('types', 'Test')->groupBy(['subType', 'year']) as $subType => $years)
                                                        <div class="border-l-4 border-indigo-500 pl-4">
                                                            <h4 class="font-semibold text-indigo-500">{{ $subType }}</h4>
                                                            @foreach ($years as $year => $marks)
                                                                <div class="bg-gray-50 p-4 rounded-lg">
                                                                    <h5 class="font-semibold text-gray-700">{{ $year }}</h5>
                                                                    <ul class="list-disc pl-5 text-gray-600">
                                                                        @foreach ($marks as $mark)
                                                                            <li>
                                                                                <span class="font-medium text-gray-800">{{ $mark->subject->name }}</span>: {{ $mark->scores }}
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>

                                            <div x-show="activeTab === 'exam'" class="space-y-4">
                                                <h3 class="text-lg font-semibold text-gray-800">Exam Marks</h3>
                                                @if($student->marks->where('types', 'Exams')->isEmpty())
                                                    <p class="text-red-600">No exam marks available for this student.</p>
                                                @else
                                                    @foreach ($student->marks->where('types', 'Exams')->groupBy(['subType', 'year']) as $subType => $years)
                                                        <div class="border-l-4 border-indigo-500 pl-4">
                                                            <h4 class="font-semibold text-indigo-500">{{ $subType }}</h4>
                                                            @foreach ($years as $year => $marks)
                                                                <div class="bg-gray-50 p-4 rounded-lg">
                                                                    <h5 class="font-semibold text-gray-700">{{ $year }}</h5>
                                                                    <ul class="list-disc pl-5 text-gray-600">
                                                                        @foreach ($marks as $mark)
                                                                            <li>
                                                                                <span class="font-medium text-gray-800">{{ $mark->subject->name }}</span>: {{ $mark->scores }}
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Attendance Modal -->
                                <div x-show="attendanceOpen" @keydown.window.escape="attendanceOpen = false" class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50" style="display: none;">
                                    <div class="bg-white rounded-lg p-6 w-full max-w-2xl relative">
                                        <div class="flex justify-between items-center mb-4">
                                            <h2 class="text-2xl font-semibold text-green-600">
                                                Attendance - {{ $student->fName }} {{ $student->lName }}
                                            </h2>
                                            <button @click="attendanceOpen = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                                        </div>

                                        <!-- Attendance Calendar -->
                                        <div id="attendance-calendar-{{ $student->id }}" class="w-full h-96"></div>
                                    </div>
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

                // Render calendar only when modal is shown
                document.querySelector('[x-data="{ open: false }"]').addEventListener('click', function () {
                    setTimeout(() => {
                        calendar.render();
                    }, 100); // Small delay to ensure modal is fully visible
                });

                calendar.render(); // Initial render
            @endforeach
        });
    </script>

</x-app-layout>
