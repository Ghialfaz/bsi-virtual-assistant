<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActiveSession extends Model
{
    protected $fillable = ['user_id', 'status', 'last_heartbeat'];

    protected function casts(): array
    {
        return [
            'last_heartbeat' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
