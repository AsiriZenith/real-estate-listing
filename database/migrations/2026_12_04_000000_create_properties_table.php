<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations: create the "properties" table.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();                                   // Primary key
            $table->foreignId('user_id')                    // Foreign key -> users.id
                  ->constrained()
                  ->cascadeOnDelete();                      // delete listings if the user is deleted
            $table->string('title');
            $table->string('property_image');               // path of the uploaded image
            $table->text('description');
            $table->string('location');
            $table->decimal('price', 15, 2);
            $table->string('contact_number', 20);
            $table->date('listing_date');
            $table->timestamps();                           // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
