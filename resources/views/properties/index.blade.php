<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">All Property Listings</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('properties.partials.flash')

            @if ($properties->isEmpty())
                <div class="bg-white p-6 rounded-lg shadow-sm text-gray-600">
                    No listings yet.
                    <a href="{{ route('properties.create') }}" class="text-indigo-600 underline">Add the first one</a>.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($properties as $property)
                        @include('properties.partials.card')
                    @endforeach
                </div>

                <div class="mt-8">{{ $properties->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
