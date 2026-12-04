{{-- One property card. Edit/Delete buttons only appear for the owner (@can uses PropertyPolicy). --}}
<div class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col">
    <img src="{{ asset('storage/'.$property->property_image) }}" alt="{{ $property->title }}"
         class="h-48 w-full object-cover">

    <div class="p-5 flex flex-col flex-1">
        <h3 class="text-lg font-semibold text-gray-900">{{ $property->title }}</h3>
        <p class="text-indigo-600 font-bold text-xl mt-1">LKR {{ number_format($property->price, 2) }}</p>

        <p class="text-sm text-gray-600 mt-2">📍 {{ $property->location }}</p>
        <p class="text-sm text-gray-600">📞 {{ $property->contact_number }}</p>
        <p class="text-sm text-gray-600">📅 {{ $property->listing_date->format('d M Y') }}</p>

        {{-- {{ }} escapes HTML, so this is safe from XSS --}}
        <p class="text-gray-700 mt-3 whitespace-pre-line flex-1">{{ $property->description }}</p>

        <p class="text-xs text-gray-500 mt-4">Published by <span class="font-medium">{{ $property->user->name }}</span></p>

        @can('update', $property)
            <div class="flex gap-2 mt-4">
                <a href="{{ route('properties.edit', $property) }}"
                   class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">Edit</a>

                <form method="POST" action="{{ route('properties.destroy', $property) }}"
                      onsubmit="return confirm('Are you sure you want to delete this listing?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-500">
                        Delete
                    </button>
                </form>
            </div>
        @endcan
    </div>
</div>
