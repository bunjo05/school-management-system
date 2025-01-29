<div>
    <h1>Student Performance</h1>

    <table class="table-auto w-full border-collapse">
        <thead>
            <tr>
                <th class="border p-2">Year</th>
                <th class="border p-2">Subject</th>
                <th class="border p-2">Marks</th>
            </tr>
        </thead>
        <tbody>
            @if($student->marks->where('types', 'Exams')->isEmpty())
                <tr>
                    <td colspan="3" class="text-red-600 text-center p-4">No exam marks available for this student.</td>
                </tr>
            @else
                @foreach ($student->marks->where('types', 'Exams')->groupBy('year') as $year => $marks)
                    @foreach ($marks as $mark)
                        <tr>
                            <td class="border p-2">{{ $year }}</td>
                            <td class="border p-2">{{ $mark->subject->name }}</td>
                            <td class="border p-2">{{ $mark->scores }}</td>
                        </tr>
                    @endforeach
                @endforeach
            @endif
        </tbody>
    </table>
</div>
