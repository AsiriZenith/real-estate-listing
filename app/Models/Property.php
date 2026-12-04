<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Property extends Model
{
    /** @use HasFactory<\Database\Factories\PropertyFactory> */
    use HasFactory;

    /**
     * Mass assignment protection:
     * only these fields can be filled from a form.
     * "user_id" is NOT here, so a user can never fake the owner of a listing.
     */
    protected $fillable = [
        'title',
        'property_image',
        'description',
        'location',
        'price',
        'contact_number',
        'listing_date',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'listing_date' => 'date',
        ];
    }

    /**
     * Each property listing belongs to one user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
