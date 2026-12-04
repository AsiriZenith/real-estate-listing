<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Demo data for screenshots and the viva.
 * Run manually with: php artisan db:seed --class=DemoSeeder
 * Safe to run more than once (it never creates duplicates).
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Two demo users, each with 3 listings
        $demoUsers = [
            [
                'name' => 'Kamal Perera',
                'email' => 'kamal@example.com',
                'listings' => [
                    ['3 Bedroom House in Nugegoda', 'Two-storey house with 3 bedrooms, 2 bathrooms, a garage and a small garden. Close to Nugegoda town and schools.', 'No. 45, Stanley Thilakaratne Mawatha, Nugegoda', 32500000, '0771234567', 3, [37, 99, 235]],
                    ['Land Plot in Kandy', '20 perch residential land with a beautiful hill view. Clear deeds, water and electricity available.', 'Peradeniya Road, Kandy', 8750000, '0771234567', 10, [22, 163, 74]],
                    ['Luxury Apartment in Colombo 03', 'Fully furnished 2 bedroom apartment on the 18th floor with sea view, pool, gym and 24 hour security.', 'Galle Road, Kollupitiya, Colombo 03', 68000000, '0779876543', 18, [147, 51, 234]],
                ],
            ],
            [
                'name' => 'Nimali Silva',
                'email' => 'nimali@example.com',
                'listings' => [
                    ['Beach Villa in Galle', 'Colonial style villa 200m from the beach. 4 bedrooms, swimming pool, ideal for a holiday home or guest house.', 'Lighthouse Street, Galle Fort, Galle', 95000000, '0712345678', 5, [8, 145, 178]],
                    ['Commercial Building in Kurunegala', 'Three-storey commercial building on the main road. Suitable for shops, offices or a bank branch.', 'Colombo Road, Kurunegala', 54000000, '0712345678', 14, [234, 88, 12]],
                    ['Tea Estate Bungalow in Nuwara Eliya', 'Cosy 3 bedroom bungalow with fireplace, surrounded by tea estates. Cool climate all year.', 'Badulla Road, Nuwara Eliya', 41500000, '0754567890', 25, [21, 128, 61]],
                ],
            ],
        ];

        foreach ($demoUsers as $demo) {
            // firstOrCreate: only creates the user if this email does not exist yet
            $user = User::firstOrCreate(
                ['email' => $demo['email']],
                ['name' => $demo['name'], 'password' => Hash::make('Password@123')]
            );

            foreach ($demo['listings'] as [$title, $description, $location, $price, $phone, $daysAgo, $colour]) {
                // Skip this listing if the user already has one with the same title
                if ($user->properties()->where('title', $title)->exists()) {
                    continue;
                }

                // Created through the relationship, so user_id is set automatically
                $user->properties()->create([
                    'title' => $title,
                    'property_image' => $this->makePlaceholderImage($title, $colour),
                    'description' => $description,
                    'location' => $location,
                    'price' => $price,
                    'contact_number' => $phone,
                    'listing_date' => now()->subDays($daysAgo)->toDateString(),
                ]);
            }
        }
    }

    /**
     * Draw a simple placeholder picture (coloured background + title) with PHP GD
     * and save it on the "public" disk. Returns the stored path, e.g. properties/xxx.jpg
     */
    private function makePlaceholderImage(string $title, array $rgb): string
    {
        $width = 800;
        $height = 500;
        $image = imagecreatetruecolor($width, $height);

        $background = imagecolorallocate($image, $rgb[0], $rgb[1], $rgb[2]);
        $white = imagecolorallocate($image, 255, 255, 255);
        imagefilledrectangle($image, 0, 0, $width, $height, $background);

        // Built-in GD font 5 is the largest bitmap font (9x15 pixels per character)
        $font = 5;
        $text = Str::limit($title, 80);
        $x = (int) (($width - imagefontwidth($font) * strlen($text)) / 2);
        $y = (int) (($height - imagefontheight($font)) / 2);
        imagestring($image, $font, max($x, 10), $y, $text, $white);

        // Save as JPG if this PHP build supports it, otherwise as PNG
        ob_start();
        if (function_exists('imagejpeg')) {
            imagejpeg($image, null, 85);
            $extension = 'jpg';
        } else {
            imagepng($image);
            $extension = 'png';
        }
        $bytes = ob_get_clean();
        imagedestroy($image);

        $path = 'properties/demo-'.Str::slug($title).'.'.$extension;
        Storage::disk('public')->put($path, $bytes);

        return $path;
    }
}
