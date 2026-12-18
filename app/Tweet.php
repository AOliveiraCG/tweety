<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\User;

class Tweet extends Model
{
    use Likeable;

    protected $guarded = [];

    public function user()  {
        return $this->belongsTo( User::class );
    }

    public function getTimeAgoAttribute()
    {
        $minutes = $this->created_at->diffInMinutes();

        if ($minutes < 1) {
            return 'just now';
        }

        if ($minutes < 60) {
            return $minutes . ($minutes === 1 ? ' minute ago' : ' minutes ago');
        }

        return $this->created_at->diffInHours() . 'h ago';
    }
}
