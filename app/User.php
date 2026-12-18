<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

use App\Tweet;

class User extends Authenticatable
{
    use Notifiable, Followable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'avatar', 'username', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function tweet()  {
        return $this->belongsToMany( Tweet::class );
    }

    public function tweets()  {
        return $this->hasMany( Tweet::class );
    }

    public function timeline() {
        $friends = $this->follows()->pluck('id');

        return Tweet::whereIn('user_id', $friends)->orWhere('user_id', $this->id)->withLikes()->latest()->paginate(4);
    }

    public function getAvatarAttribute( $value ) {
        if ( $value ) {
            return str_replace( '/avatars/','/storage/avatars/', asset( $value ) ); // Preferia não ter feito assim mas o instrutor n teve este problema e eu não consegui ver rapidamente outras soluções.
        }
        return NULL;
    }

    public function getRouteKeyName() {
        return 'username';
    }

    public function path( $append = '') {
        return route('profile', $this->username ) . ('/'. $append);
    }
    
    public function setPasswordAttribute( $value ) {
        $this->attributes['password'] = bcrypt( $value );
    }
}