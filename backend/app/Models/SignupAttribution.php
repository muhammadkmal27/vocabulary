<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SignupAttribution extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'visitor_id',
        'first_page',
        'last_page',
        'register_page',
        'method',
        'pages_viewed',
        'first_seen_at',
        'last_seen_before_signup_at',
    ];

    protected function casts(): array
    {
        return [
            'pages_viewed' => 'integer',
            'first_seen_at' => 'datetime',
            'last_seen_before_signup_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
