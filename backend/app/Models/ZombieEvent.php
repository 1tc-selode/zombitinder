<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZombieEvent extends Model
{
    protected $table = 'events';

    protected $fillable = ['zombie_id', 'survivor_id', 'match_id', 'type'];

    public function zombie()
    {
        return $this->belongsTo(User::class, 'zombie_id');
    }

    public function survivor()
    {
        return $this->belongsTo(User::class, 'survivor_id');
    }

    public function match()
    {
        return $this->belongsTo(ZombieMatch::class, 'match_id');
    }
}
