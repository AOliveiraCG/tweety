<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;

class FollowsController extends Controller
{
    public function store( User $user ) {

        if ( !auth()->user()->isFollowing( request('user') ) ) {
            auth()->user()->follow( request('user') );
        }
        else {
            auth()->user()->unfollow( request('user') );
        }

        return redirect()->back();
    }
}
