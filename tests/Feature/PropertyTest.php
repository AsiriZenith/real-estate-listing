<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Feature tests for the real estate listings.
 * Run with: php artisan test
 * (uses an in-memory SQLite database, so the real MySQL data is never touched)
 */
class PropertyTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Luxury House in Colombo 7',
            // PNG, because this PHP build's GD extension has no JPEG support (fake JPEGs cannot be generated)
            'property_image' => UploadedFile::fake()->image('house.png'),
            'description' => 'A beautiful 4 bedroom house.',
            'location' => 'Colombo 07',
            'price' => 45000000,
            'contact_number' => '0771234567',
            'listing_date' => '2026-12-04',
        ], $overrides);
    }

    public function test_guest_cannot_access_protected_pages(): void
    {
        $this->get('/properties')->assertRedirect('/login');
        $this->get('/my-listings')->assertRedirect('/login');
        $this->get('/properties/create')->assertRedirect('/login');
    }

    public function test_user_can_create_a_listing(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/properties', $this->validData())
            ->assertRedirect('/my-listings');

        $property = Property::first();
        $this->assertSame($user->id, $property->user_id);   // linked to the logged-in user
        Storage::disk('public')->assertExists($property->property_image);
    }

    public function test_create_listing_validation_fails_with_invalid_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/properties', $this->validData(['title' => '', 'price' => 'abc', 'contact_number' => '12']))
            ->assertSessionHasErrors(['title', 'price', 'contact_number']);

        $this->assertDatabaseCount('properties', 0);
    }

    public function test_all_listings_page_shows_listings_from_all_users(): void
    {
        $mine = Property::factory()->create(['title' => 'My House']);
        $other = Property::factory()->create(['title' => 'Other House']);

        $this->actingAs($mine->user)
            ->get('/properties')
            ->assertOk()
            ->assertSee('My House')
            ->assertSee('Other House')
            ->assertSee($other->user->name);
    }

    public function test_my_listings_page_shows_only_my_listings(): void
    {
        $mine = Property::factory()->create(['title' => 'My House']);
        Property::factory()->create(['title' => 'Other House']);

        $this->actingAs($mine->user)
            ->get('/my-listings')
            ->assertOk()
            ->assertSee('My House')
            ->assertDontSee('Other House');
    }

    public function test_owner_can_update_listing(): void
    {
        $property = Property::factory()->create();

        $this->actingAs($property->user)
            ->put("/properties/{$property->id}", $this->validData([
                'title' => 'Updated Title',
                'property_image' => null,   // keep the old image
            ]))
            ->assertRedirect('/my-listings');

        $this->assertSame('Updated Title', $property->fresh()->title);
    }

    public function test_user_cannot_edit_or_update_another_users_listing(): void
    {
        $property = Property::factory()->create(['title' => 'Original']);
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)->get("/properties/{$property->id}/edit")->assertForbidden();
        $this->actingAs($otherUser)
            ->put("/properties/{$property->id}", $this->validData(['title' => 'Hacked', 'property_image' => null]))
            ->assertForbidden();

        $this->assertSame('Original', $property->fresh()->title);
    }

    public function test_owner_can_delete_listing(): void
    {
        Storage::fake('public');
        $property = Property::factory()->create();

        $this->actingAs($property->user)
            ->delete("/properties/{$property->id}")
            ->assertRedirect('/my-listings');

        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
    }

    public function test_user_cannot_delete_another_users_listing(): void
    {
        $property = Property::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($otherUser)
            ->delete("/properties/{$property->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('properties', ['id' => $property->id]);
    }

    public function test_user_id_cannot_be_mass_assigned(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $victim = User::factory()->create();

        $this->actingAs($user)->post('/properties', $this->validData(['user_id' => $victim->id]));

        $this->assertSame($user->id, Property::first()->user_id);
    }
}
