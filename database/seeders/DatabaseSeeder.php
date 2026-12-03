<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! Schema::hasTable('tbl_login')) {
            Artisan::call('migrate', ['--force' => true]);
        }

        $today = date('Y-m-d');

        // 1. Admin Login Accounts (tbl_login used by /auth/login)
        $logins = [
            [
                'name' => 'Manmohan Samal Admin',
                'email' => 'admin@manmohansamal.com',
                'mobile' => '9437019822',
                'password' => md5('Admin@123'),
                'salt_password' => 'Admin@123',
                'is_active' => '1',
                'date_time' => $today,
            ],
            [
                'name' => 'Manmohan Samal',
                'email' => 'manmohansamal19@gmail.com',
                'mobile' => '9437019822',
                'password' => '38ce9410713bfb80eaf51556ac131131',
                'salt_password' => null,
                'is_active' => '1',
                'date_time' => $today,
            ],
        ];

        foreach ($logins as $login) {
            DB::table('tbl_login')->updateOrInsert(
                ['email' => $login['email']],
                $login
            );
        }

        // Standard Laravel users table record
        if (Schema::hasTable('users')) {
            DB::table('users')->updateOrInsert(
                ['email' => 'admin@manmohansamal.com'],
                [
                    'name' => 'Manmohan Samal Admin',
                    'password' => Hash::make('Admin@123'),
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // 2. Slider Images
        if (DB::table('tbl_slider')->count() === 0) {
            DB::table('tbl_slider')->insert([
                [
                    'slider_image' => 'admin-assets/images/slider/thumbnail_images/1661945274banner_image.jpg',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
                [
                    'slider_image' => 'admin-assets/images/slider/thumbnail_images/1661945371banner_image.jpg',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
            ]);
        }

        // 3. Journey Highlights
        if (DB::table('tbl_journey')->count() === 0) {
            DB::table('tbl_journey')->insert([
                [
                    'image' => 'admin-assets/images/journey/thumbnail_images/1661947740highlight_4.jpg',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
                [
                    'image' => 'admin-assets/images/journey/thumbnail_images/1662098428highlight_3.jpg',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
                [
                    'image' => 'admin-assets/images/journey/thumbnail_images/1662098437highlight_2.jpg',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
                [
                    'image' => 'admin-assets/images/journey/thumbnail_images/1662098446highlight_1.jpg',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
                [
                    'image' => 'admin-assets/images/journey/thumbnail_images/1662098456highlight_5.jpg',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
            ]);
        }

        // 4. Gallery Images
        if (DB::table('tbl_gallery')->count() === 0) {
            DB::table('tbl_gallery')->insert([
                [
                    'image' => 'admin-assets/images/gallery/thumbnail_images/1662039392pic1.webp',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
                [
                    'image' => 'admin-assets/images/gallery/thumbnail_images/1662039417pic2.webp',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
                [
                    'image' => 'admin-assets/images/gallery/thumbnail_images/1662039432pic3.webp',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
                [
                    'image' => 'admin-assets/images/gallery/thumbnail_images/1662039444pic4.webp',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
                [
                    'image' => 'admin-assets/images/gallery/thumbnail_images/1662039454pic5.webp',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
                [
                    'image' => 'admin-assets/images/gallery/thumbnail_images/1662039471pic6.webp',
                    'date_time' => $today,
                    'is_active' => '1',
                ],
            ]);
        }

        // 5. Media Coverage
        if (DB::table('tbl_media_coverage')->count() === 0) {
            DB::table('tbl_media_coverage')->insert([
                [
                    'media_type' => 'youtube',
                    'youtube_url' => 'https://www.youtube.com/embed/SNlazv6y1V8',
                    'video' => null,
                    'date_time' => $today,
                    'is_active' => '1',
                ],
            ]);
        }

        // 6. In Press
        if (DB::table('tbl_press')->count() === 0) {
            DB::table('tbl_press')->insert([
                [
                    'title' => "I Am Unaware Who Barged Into Collector's Office, Says BJP's Manmohan Samal.",
                    'link' => 'https://www.youtube.com/watch?v=SNlazv6y1V8',
                    'media_type' => 'youtube',
                    'youtube_url' => 'https://www.youtube.com/embed/SNlazv6y1V8',
                    'video' => null,
                    'date_time' => $today,
                    'is_active' => '1',
                ],
            ]);
        }
    }
}
