<div>
    <div class="mt-6 p-4 border rounded-lg bg-gray-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Circulars</h3>

        @if($circulars->isEmpty())
            <p class="text-gray-700">No circulars available for your Student.</p>
        @else
            @foreach($circulars as $circular)
                <div class="mb-2">
                    <h4 class="font-semibold text-indigo-600">{{ $circular->title }}</h4>
                    <p>{!! $circular->description !!}</p>
                </div>
            @endforeach
        @endif
    </div>
</div>
