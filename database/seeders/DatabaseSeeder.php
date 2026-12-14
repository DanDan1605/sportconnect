<?php

namespace Database\Seeders;

use App\Models\Coach;
use App\Models\Court;
use App\Models\Player;
use App\Models\SportsSession;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin (users table)
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@sportconnect.test',
            'password' => Hash::make('password'),
        ]);

        // 2. Coach (coaches table)
        $coach1 = Coach::create([
            'name' => 'Coach Hafiz',
            'email' => 'coach@sportconnect.test',
            'password' => Hash::make('password'),
            'phone' => '013-9876543',
            'sport_specialty' => 'Badminton',
            'skill_tier' => 'National',
            'coaching_rate' => 60.00,
            'is_verified' => true,
        ]);

        // 3. Player (players table)
        Player::create([
            'name' => 'Aiman Player',
            'email' => 'player@sportconnect.test',
            'password' => Hash::make('password'),
            'phone' => '017-5551234',
            'skill_tier' => 'Intermediate',
            'preferred_sport' => 'Badminton',
        ]);

        // 4. Courts (Only Futsal, Badminton, Volleyball)
        $court1 = Court::create([
            'name' => 'Arena Badminton Bangsar (Court A)',
            'sport_type' => 'Badminton',
            'state' => 'Kuala Lumpur',
            'area' => 'Bangsar',
            'hourly_rate' => 35.00,
            'status' => 'available',
        ]);

        Court::create([
            'name' => 'Cheras Smash Hub (Court 2)',
            'sport_type' => 'Badminton',
            'state' => 'Kuala Lumpur',
            'area' => 'Cheras',
            'hourly_rate' => 28.00,
            'status' => 'available',
        ]);

        $court3 = Court::create([
            'name' => 'PJ Indoor Volleyball Arena',
            'sport_type' => 'Volleyball',
            'state' => 'Selangor',
            'area' => 'Petaling Jaya',
            'hourly_rate' => 55.00,
            'status' => 'available',
        ]);

        Court::create([
            'name' => 'Shah Alam Futsal Complex (Pitch 1)',
            'sport_type' => 'Futsal',
            'state' => 'Selangor',
            'area' => 'Shah Alam',
            'hourly_rate' => 80.00,
            'status' => 'available',
        ]);

        // 5. Sports Sessions
        SportsSession::create([
            'court_id' => $court1->id,
            'coach_id' => $coach1->id,
            'title' => 'KL Intermediate Doubles Coaching & Sparring',
            'address' => 'No. 12, Jalan Maarof, Bangsar, 59000 Kuala Lumpur',
            'mode' => 'Skill-Leveled',
            'skill_tier' => 'Intermediate',
            'price_per_slot' => 25.00,
            'max_players' => 6,
            'session_date' => now()->addDays(2)->setTime(20, 0),
            'status' => 'open',
        ]);

        SportsSession::create([
            'court_id' => $court3->id,
            'coach_id' => null,
            'title' => 'Weekend PJ Casual Volleyball Funplay',
            'address' => 'Lot 88, Jalan Utara, Seksyen 52, 46200 Petaling Jaya, Selangor',
            'mode' => 'Funplay',
            'skill_tier' => 'Beginner',
            'price_per_slot' => 15.00,
            'max_players' => 12,
            'session_date' => now()->addDays(3)->setTime(18, 0),
            'status' => 'open',
        ]);
    }
}