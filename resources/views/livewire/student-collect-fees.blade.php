<section>
<h2 class="text-center text-2xl font-semibold text-indigo-600">Student Fees</h2>

<div class="bg-white shadow-md rounded-lg p-4">
    <h2 class="text-lg font-semibold mb-4 text-center text-indigo-600">Collected Fees for {{ $student->fName }} {{ $student->lName }}</h2>

    @if($collectFees->isEmpty())
        <p class="text-gray-600 text-center">No fees have been collected for this student yet.</p>
    @else
        <table class="w-full table-auto">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="px-6 py-3 text-center">Fee Category</th>
                    <th class="px-6 py-3 text-center">Subcategory</th>
                    <th class="px-6 py-3 text-center">Amount Received</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalReceived = 0;
                    $totalAssignedFees = $assignedFees->sum(function ($assignedFee) {
                        return $assignedFee->fee->amount ?? 0;
                    });
                    $totalRemainingBalance = 0;
                    $previousCategory = null;
                    $previousSubcategory = null;
                @endphp

                @foreach($collectFees as $fee)
                    @php
                        $totalReceived += $fee->amount;
                        $remainingAmount = max($totalAssignedFees - $totalReceived, 0);
                    @endphp

                    <tr class="hover:bg-gray-50 transition-all">
                        @if($fee->fee_category->name == $previousCategory)
                            <td class="px-6 py-4 text-center"></td> <!-- Empty cell to merge with the previous one -->
                        @else
                            <td class="px-6 py-4 text-center font-semibold text-indigo-600">{{ $fee->fee_category->name }}</td>
                        @endif

                        @if($fee->fee_subcategory && $fee->fee_subcategory->name == $previousSubcategory)
                            <td class="px-6 py-4 text-center"></td> <!-- Empty cell to merge with the previous one -->
                        @else
                            <td class="px-6 py-4 text-center text-gray-700">{{ $fee->fee_subcategory ? $fee->fee_subcategory->name : 'N/A' }}</td>
                        @endif

                        <td class="px-6 py-4 text-center text-gray-800">{{ number_format($fee->amount, 2) }}</td>
                    </tr>

                    @php
                        $previousCategory = $fee->fee_category->name;
                        $previousSubcategory = $fee->fee_subcategory ? $fee->fee_subcategory->name : null;
                    @endphp
                @endforeach

                <tr class="bg-indigo-100 font-semibold">
                    <td colspan="2" class="px-6 py-4 text-right">Total Collected:</td>
                    <td class="px-6 py-4 text-center">{{ number_format($totalReceived, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="mt-6 text-lg font-semibold text-center text-indigo-600">Remaining Amount</div>
        <table class="w-full table-auto mt-2">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="px-6 py-3 text-center">Fee Category</th>
                    <th class="px-6 py-3 text-center">Subcategory</th>
                    <th class="px-6 py-3 text-center">Remaining Amount</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $remainingAmountsByCategory = [];
                @endphp

                @foreach($assignedFees as $assignedFee)
                    @php
                        $assignedAmount = $assignedFee->fee->amount ?? 0;
                        $collectedAmount = $collectFees->where('fee_id', $assignedFee->fee_id)->sum('amount');
                        $remainingAmount = max($assignedAmount - $collectedAmount, 0);
                    @endphp

                    <tr class="hover:bg-gray-50 transition-all">
                        <td class="px-6 py-4 text-center text-indigo-600">{{ $assignedFee->fee_category->name }}</td>
                        <td class="px-6 py-4 text-center text-gray-700">{{ $assignedFee->fee_subcategory ? $assignedFee->fee_subcategory->name : 'N/A' }}</td>
                        <td class="px-6 py-4 text-center text-gray-800">{{ number_format($remainingAmount, 2) }}</td>
                    </tr>

                    @php
                        $remainingAmountsByCategory[$assignedFee->fee_category->name] = $remainingAmount;
                    @endphp
                @endforeach
            </tbody>
        </table>

    @endif
</div>
</section>
