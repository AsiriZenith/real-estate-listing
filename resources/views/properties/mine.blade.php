<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Listings</h2>
            <a href="{{ route('properties.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">+ Add Listing</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('properties.partials.flash')

            @if ($properties->isEmpty())
                <div class="bg-white p-6 rounded-lg shadow-sm text-gray-600">
                    You have not published any listings yet.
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
