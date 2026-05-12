<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Default Admin
        \App\Models\User::create([
            'name' => 'LuxeDrive Admin',
            'email' => 'admin@luxedrive.com',
            'password' => bcrypt('password123'),
        ]);

        // Vehicles (Prices in LKR)
        \App\Models\Vehicle::create([
            'name' => 'Mercedes-Benz S-Class',
            'brand' => 'Mercedes-Benz',
            'model' => '2023',
            'type' => 'Luxury Sedan',
            'daily_rate' => 75000,
            'transmission' => 'Automatic',
            'fuel' => 'Petrol',
            'seats' => 5,
            'image_path' => 'images/cars/mercedes.png'
        ]);

        \App\Models\Vehicle::create([
            'name' => 'Range Rover Autobiography',
            'brand' => 'Land Rover',
            'model' => '2022',
            'type' => 'Premium SUV',
            'daily_rate' => 95000,
            'transmission' => 'Automatic',
            'fuel' => 'Diesel',
            'seats' => 7,
            'image_path' => 'images/cars/range-rover.png'
        ]);

        \App\Models\Vehicle::create([
            'name' => 'BMW 7 Series',
            'brand' => 'BMW',
            'model' => '2023',
            'type' => 'Luxury Sedan',
            'daily_rate' => 70000,
            'transmission' => 'Automatic',
            'fuel' => 'Petrol',
            'seats' => 5,
            'image_path' => 'images/cars/bmw.png'
        ]);

        // Tours (Sri Lankan Destinations)
        \App\Models\Tour::create([
            'name' => 'Cultural Kandy Escape',
            'description' => 'Visit the Temple of the Tooth and the beautiful Peradeniya Gardens in luxury.',
            'duration' => 'Day Tour',
            'price' => 45000,
            'image_path' => 'images/hero.png'
        ]);

        \App\Models\Tour::create([
            'name' => 'Galle Fort Heritage',
            'description' => 'Explore the historic Dutch Fort and the pristine beaches of Unawatuna.',
            'duration' => 'Full Day',
            'price' => 55000,
            'image_path' => 'images/cars/range-rover.png'
        ]);

        \App\Models\Tour::create([
            'name' => 'Sigiriya Rock Fortress',
            'description' => 'A royal journey to the 8th wonder of the world with premium comfort.',
            'duration' => 'Full Day',
            'price' => 65000,
            'image_path' => 'images/hero.png'
        ]);

        // Site Settings (Sri Lanka Specific)
        \App\Models\Setting::create(['key' => 'hero_title', 'value' => 'Sri Lanka\'s Ultimate Luxury Drive.']);
        \App\Models\Setting::create(['key' => 'hero_subtitle', 'value' => 'Experience the island in unparalleled style with the finest luxury fleet in Colombo.']);
        \App\Models\Setting::create(['key' => 'about_title', 'value' => 'The Premier Luxury Fleet in Sri Lanka.']);
        \App\Models\Setting::create(['key' => 'about_content', 'value' => 'LuxeDrive is Sri Lanka\'s leading premium car rental service, offering an exclusive collection of high-end vehicles for weddings, corporate travel, and luxury island tours.']);
        \App\Models\Setting::create(['key' => 'contact_address', 'value' => 'No. 45, Independence Avenue, Colombo 07, Sri Lanka']);
        \App\Models\Setting::create(['key' => 'contact_email', 'value' => 'booking@luxedrive.lk']);
        \App\Models\Setting::create(['key' => 'contact_phone', 'value' => '+94 77 123 4567']);
    }
}
