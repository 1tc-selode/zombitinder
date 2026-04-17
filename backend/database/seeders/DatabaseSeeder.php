<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\Swipe;
use App\Models\ZombieMatch;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = [
            ['name' => 'Rotting Rick',     'type' => 'zombie',   'bio' => 'Lost my jaw but not my charm. Looking for someone to share a brain with. 🧠',          'age' => 142, 'location' => 'Graveyard District',  'status' => 'alive', 'avatar' => 'rotting rick.png'],
            ['name' => 'Zombie Zara',      'type' => 'zombie',   'bio' => 'Former yoga instructor. Still flexible, just a bit more... stiff.',                     'age' => 89,  'location' => 'Downtown Ruins',       'status' => 'alive', 'avatar' => 'zombie zara.png'],
            ['name' => 'Brainy Bob',       'type' => 'zombie',   'bio' => 'Ironic name, I know. I eat them, not have them. Swipe right if you taste good!',        'age' => 200, 'location' => 'Abandoned Mall',        'status' => 'alive', 'avatar' => 'brainy bob.png'],
            ['name' => 'Decay Donna',      'type' => 'zombie',   'bio' => 'My skin is peeling but my personality is magnetic. Love long walks through rubble.',    'age' => 67,  'location' => 'Sewer Network',         'status' => 'alive', 'avatar' => 'Decay Donna.png'],
            ['name' => 'Groaning Greg',    'type' => 'zombie',   'bio' => 'Strong silent type. Mostly because my vocal cords are gone. Great listener though!',    'age' => 310, 'location' => 'Old Cemetery',          'status' => 'alive', 'avatar' => 'Groaning Greg.png'],
            ['name' => 'Survivor Sarah',   'type' => 'survivor', 'bio' => 'Expert scavenger. Can hotwire anything. Looking for someone who wont eat me.',          'age' => 28,  'location' => 'Fortified School',      'status' => 'alive', 'avatar' => 'Survivor Sarah.png'],
            ['name' => 'Tough Tony',       'type' => 'survivor', 'bio' => 'Ex-marine. 847 zombie kills and counting. Secretly lonely. Dont tell anyone.',          'age' => 35,  'location' => 'Military Bunker',       'status' => 'alive', 'avatar' => 'Tough Tony.png'],
            ['name' => 'Nurse Nina',       'type' => 'survivor', 'bio' => 'I can patch you up! Unless youre a zombie, then... well, maybe still swipe right? 😅',  'age' => 31,  'location' => 'Hospital Rooftop',      'status' => 'alive', 'avatar' => 'Nurse Nina.png'],
            ['name' => 'Crafty Carlos',    'type' => 'survivor', 'bio' => 'Built a fortress from IKEA furniture. Yes, without instructions. Impressed yet?',       'age' => 24,  'location' => 'IKEA Fortress',         'status' => 'alive', 'avatar' => 'Crafty Carlos.png'],
            ['name' => 'Lucky Lucy',       'type' => 'survivor', 'bio' => 'Survived 3 hordes, 2 betrayals, and a bad haircut. Still optimistic about love! 💕',    'age' => 22,  'location' => 'Rooftop Garden',        'status' => 'alive', 'avatar' => 'Lucky Lucy.png'],
        ];

        foreach ($profiles as $p) {
            $user = User::create([
                'name'     => $p['name'],
                'email'    => strtolower(str_replace(' ', '.', $p['name'])) . '@zombitinder.com',
                'password' => Hash::make('password123'),
            ]);

            Profile::create([
                'user_id'  => $user->id,
                'name'     => $p['name'],
                'type'     => $p['type'],
                'bio'      => $p['bio'],
                'age'      => $p['age'],
                'location' => $p['location'],
                'status'   => $p['status'],
                'avatar'   => $p['avatar'],
            ]);
        }

        // Create some mutual swipes & matches between zombies and survivors
        $zombies   = User::whereHas('profile', fn($q) => $q->where('type', 'zombie'))->pluck('id')->toArray();
        $survivors = User::whereHas('profile', fn($q) => $q->where('type', 'survivor'))->pluck('id')->toArray();

        // Match first 3 zombies with first 3 survivors (mutual likes)
        for ($i = 0; $i < 3 && $i < count($zombies) && $i < count($survivors); $i++) {
            $zId = $zombies[$i];
            $sId = $survivors[$i];

            Swipe::create(['swiper_id' => $zId, 'swiped_id' => $sId, 'direction' => 'like']);
            Swipe::create(['swiper_id' => $sId, 'swiped_id' => $zId, 'direction' => 'like']);

            $u1 = min($zId, $sId);
            $u2 = max($zId, $sId);
            ZombieMatch::firstOrCreate(['user1_id' => $u1, 'user2_id' => $u2]);
        }
    }
}
