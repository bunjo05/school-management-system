<div class="max-w-5xl mx-auto bg-white shadow-lg rounded-lg p-8">
    <!-- Student Name and Title -->
    <h1 class="text-4xl font-extrabold text-center text-gray-800">{{ $student->fName }} {{ $student->lName }}</h1>
    <h2 class="text-xl font-semibold text-center text-gray-600 mt-2 mb-6">Student Performance Overview</h2>

    <!-- Separate Exams and Tests -->
    @foreach (['Exams', 'Test'] as $type)
        @php
            $marksForType = $student->marks->where('types', $type);
        @endphp

        @if ($marksForType->isEmpty())
            <div class="bg-red-100 text-red-700 text-center p-4 rounded-lg mt-6 shadow-md">
                <p class="font-medium">No {{ strtolower($type) }} marks available for this student.</p>
            </div>
        @else
            <!-- Section for Exams or Tests -->
            <div class="mt-8">
                <h3 class="text-2xl font-semibold text-center text-indigo-600">{{ $type }}</h3>
                <div class="space-y-6">
                    <!-- Group marks by Year and SubType -->
                    @foreach ($marksForType->groupBy(['year', 'subType']) as $year => $subTypes)
                        @foreach ($subTypes as $subType => $marks)
                            <div class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
                                <h4 class="text-lg font-semibold text-gray-800">Year: {{ $year }} - {{ $subType }}</h4>
                                <div class="overflow-x-auto mt-4">
                                    <table class="min-w-full bg-gray-50 rounded-lg overflow-hidden shadow-sm">
                                        <thead class="bg-indigo-100 text-gray-700">
                                            <tr>
                                                <th class="border p-4 text-left">Subject</th>
                                                <th class="border p-4 text-left">Marks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($marks as $mark)
                                                <tr class="border-b hover:bg-indigo-50">
                                                    <td class="border p-4 text-gray-800">{{ $mark->subject->name }}</td>
                                                    <td class="border p-4 font-semibold text-gray-900">{{ $mark->scores }}%</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
</div>
