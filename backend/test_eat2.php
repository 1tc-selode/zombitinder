<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Profile;
use App\Models\ZombieMatch;

// Get zombie and survivor with a match
$zombie = User::whereHas('profile', fn($q) => $q->where('type', 'zombie'))->first();
$survivor = User::whereHas('profile', fn($q) => $q->where('type', 'survivor'))->first();

// Create match if not exists
$u1 = min($zombie->id, $survivor->id);
$u2 = max($zombie->id, $survivor->id);
ZombieMatch::firstOrCreate(['user1_id' => $u1, 'user2_id' => $u2]);

echo "Zombie: {$zombie->id}, Survivor: {$survivor->id}\n";

// Login as zombie
$token = $zombie->createToken('test')->plainTextToken;

// Check survivor status before
$sp = Profile::where('user_id', $survivor->id)->first();
echo "Survivor status BEFORE: {$sp->status}\n";

// Call eat
$ch = curl_init('http://127.0.0.1:8000/api/events/eat');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer {$token}",
    "Content-Type: application/json",
    "Accept: application/json",
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['survivor_id' => $survivor->id]));
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "Eat response HTTP {$httpCode}: {$response}\n";

// Check survivor status after
$sp->refresh();
echo "Survivor status AFTER: {$sp->status}\n";
