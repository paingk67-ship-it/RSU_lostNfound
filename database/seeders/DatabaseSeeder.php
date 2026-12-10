<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal() || ! config('demo.seeding_enabled')) {
            return;
        }

        $demoPassword = config('demo.password');

        if (! is_string($demoPassword) || $demoPassword === '') {
            throw new \RuntimeException('Set DEMO_PASSWORD before enabling local demo seeding.');
        }

        User::create([
            'name' => 'Demo Administrator', 'email' => 'admin@example.test',
            'password' => $demoPassword, 'role' => 'admin',
        ]);

        $studentOne = User::create([
            'name' => 'Demo Student One', 'email' => 'student.one@example.test',
            'password' => $demoPassword, 'role' => 'student',
        ]);
        $studentTwo = User::create([
            'name' => 'Demo Student Two', 'email' => 'student.two@example.test',
            'password' => $demoPassword, 'role' => 'student',
        ]);

        $studentContact = 'student.one@example.test, 000-000-0000';

        $studentOne->items()->create(['type' => 'lost', 'name' => 'Blue Water Bottle', 'category' => 'Other',
            'description' => 'Blue metal bottle with a white cap.', 'location' => 'Building 5 Cafeteria',
            'date' => '2026-10-28', 'contact' => $studentContact, 'status' => 'open']);

        $studentTwo->items()->create(['type' => 'found', 'name' => 'Student ID Card', 'category' => 'Wallets & Cards',
            'description' => 'Blue RIC student ID card with a black lanyard.', 'location' => 'Library, 2nd Floor',
            'date' => '2026-10-30', 'contact' => 'student.two@example.test, 000-000-0000', 'status' => 'open']);

        $studentOne->items()->create(['type' => 'lost', 'name' => 'Wireless Earbuds', 'category' => 'Electronics',
            'description' => 'White earbuds in a black charging case.', 'location' => 'Lecture Hall A',
            'date' => '2026-10-29', 'contact' => $studentContact, 'status' => 'open']);

        $studentOne->items()->create(['type' => 'found', 'name' => 'Black Backpack', 'category' => 'Bags',
            'description' => 'Black backpack with a laptop sleeve.', 'location' => 'Main Gate',
            'date' => '2026-10-27', 'contact' => $studentContact, 'status' => 'resolved']);

        $studentOne->items()->create(['type' => 'lost', 'name' => 'Calculus Textbook', 'category' => 'Books',
            'description' => 'Calculus textbook with a green cover.', 'location' => 'Room 305',
            'date' => '2026-10-25', 'contact' => $studentContact, 'status' => 'resolved']);

        $studentOne->items()->create(['type' => 'found', 'name' => 'Car Keys (Toyota)', 'category' => 'Keys',
            'description' => 'Toyota key with a red keychain.', 'location' => 'Parking Lot B',
            'date' => '2026-10-31', 'contact' => $studentContact, 'status' => 'open']);
    }
}
