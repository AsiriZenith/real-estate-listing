<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    /**
     * 2.5 View All Listings: listings from every user, newest first.
     */
    public function index(): View
    {
        $properties = Property::with('user')   // eager load the owner (avoids N+1 queries)
            ->latest()
            ->paginate(9);

        return view('properties.index', compact('properties'));
    }

    /**
     * 2.6 My Listings: only the logged-in user's listings.
     */
    public function mine(Request $request): View
    {
        $properties = $request->user()
            ->properties()
            ->latest()
            ->paginate(9);

        return view('properties.mine', compact('properties'));
    }

    /**
     * 2.4 Show the "create listing" form.
     */
    public function create(): View
    {
        return view('properties.create');
    }

    /**
     * 2.4 Validate and save a new listing.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(imageRequired: true));

        // Save the uploaded image in storage/app/public/properties
        $data['property_image'] = $request->file('property_image')->store('properties', 'public');

        // Create the listing through the relationship,
        // so user_id is set automatically to the logged-in user.
        $request->user()->properties()->create($data);

        return redirect()->route('properties.mine')
            ->with('success', 'Property listing created successfully.');
    }

    /**
     * 2.7 Show the edit form (owner only).
     */
    public function edit(Property $property): View
    {
        Gate::authorize('update', $property);   // 403 if not the owner

        return view('properties.edit', compact('property'));
    }

    /**
     * 2.7 Validate and save changes (owner only).
     */
    public function update(Request $request, Property $property): RedirectResponse
    {
        Gate::authorize('update', $property);

        $data = $request->validate($this->rules(imageRequired: false));

        // Replace the image only if a new one was uploaded, otherwise keep the old one
        if ($request->hasFile('property_image')) {
            Storage::disk('public')->delete($property->property_image);
            $data['property_image'] = $request->file('property_image')->store('properties', 'public');
        } else {
            unset($data['property_image']);
        }

        $property->update($data);

        return redirect()->route('properties.mine')
            ->with('success', 'Property listing updated successfully.');
    }

    /**
     * 2.8 Delete a listing (owner only).
     */
    public function destroy(Property $property): RedirectResponse
    {
        Gate::authorize('delete', $property);

        Storage::disk('public')->delete($property->property_image);
        $property->delete();

        return redirect()->route('properties.mine')
            ->with('success', 'Property listing deleted successfully.');
    }

    /**
     * Validation rules shared by create and update.
     */
    private function rules(bool $imageRequired): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'property_image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'contact_number' => ['required', 'regex:/^\+?[0-9]{9,15}$/'],
            'listing_date' => ['required', 'date'],
        ];
    }
}
