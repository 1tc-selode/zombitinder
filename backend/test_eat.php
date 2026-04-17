<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\ZombieMatch;

$zombie = User::whereHas('profile', fn($q) => $q->where('type', 'zombie'))->first();
$survivor = User::whereHas('profile', fn($q) => $q->where('type', 'survivor'))->first();

echo "Zombie ID: {$zombie->id}, Survivor ID: {$survivor->id}\n";

// Create a match between them
$u1 = min($zombie->id, $survivor->id);
$u2 = max($zombie->id, $survivor->id);
$match = ZombieMatch::firstOrCreate(['user1_id' => $u1, 'user2_id' => $u2]);
echo "Match ID: {$match->id}\n";

// Create token
$token = $zombie->createToken('test')->plainTextToken;
echo "Token: {$token}\n";

// Now test eat endpoint via curl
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

echo "HTTP {$httpCode}: {$response}\n";
