{{-- Shared form fields for Create and Edit. $property is null on the create page. --}}
@php($property = $property ?? null)

<div class="space-y-5">
    <div>
        <x-input-label for="title" value="Property Title" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                      :value="old('title', $property?->title)" required maxlength="255" />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="property_image" value="Property Image (jpg, png, webp, max 2MB)" />
        @if ($property)
            <img src="{{ asset('storage/'.$property->property_image) }}" alt="Current image"
                 class="mt-2 h-32 w-48 object-cover rounded-md border">
            <p class="text-sm text-gray-500 mt-1">Leave empty to keep the current image.</p>
        @endif
        <input id="property_image" name="property_image" type="file" accept="image/*"
               class="mt-1 block w-full text-sm text-gray-700" {{ $property ? '' : 'required' }}>
        <x-input-error :messages="$errors->get('property_image')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="Property Description" />
        <textarea id="description" name="description" rows="5" required
                  class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $property?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="location" value="Location / Address" />
        <x-text-input id="location" name="location" type="text" class="mt-1 block w-full"
                      :value="old('location', $property?->location)" required maxlength="255" />
        <x-input-error :messages="$errors->get('location')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div>
            <x-input-label for="price" value="Price (LKR)" />
            <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full"
                          :value="old('price', $property?->price)" required />
            <x-input-error :messages="$errors->get('price')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="contact_number" value="Contact Number" />
            <x-text-input id="contact_number" name="contact_number" type="text" placeholder="0771234567"
                          class="mt-1 block w-full"
                          :value="old('contact_number', $property?->contact_number)" required />
            <x-input-error :messages="$errors->get('contact_number')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="listing_date" value="Listing Date" />
            <x-text-input id="listing_date" name="listing_date" type="date" class="mt-1 block w-full"
                          :value="old('listing_date', $property?->listing_date?->format('Y-m-d') ?? now()->format('Y-m-d'))" required />
            <x-input-error :messages="$errors->get('listing_date')" class="mt-2" />
        </div>
    </div>
</div>
