<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use App\User;

class ProfilesController extends Controller
{
    public function show( User $user ) {
        return view('profiles.show', [
            'user' => $user,
            'tweets' => $user->tweets()->withLikes()->paginate(4)
        ]);
    }

    public function edit( User $user ) {
        $this->authorize('edit', $user );
        
        return view('profiles.edit', [
            'user' => $user
        ]);
    }

    public function update( Request $request, User $user ) {
        $this->authorize('edit', $user);

        $attributes = $request->validate([
            'username' => ['string', 'required', 'max:255', 'alpha_dash', Rule::unique('users')->ignore( $user )],
            'name' => ['string', 'required', 'max:255'],
            'avatar' => ['nullable', 'file'],
            'email' => ['string', 'required', 'email', 'max:255', Rule::unique('users')->ignore( $user )],
            'password' => ['nullable', 'string', 'min:8', 'max:255', 'required_with:password_confirmation', 'confirmed'],
            'password_confirmation' => ['required_with:password'],
        ]);

        if ($request->hasFile('avatar')) {
            $attributes['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($attributes['avatar']);
        }

        unset($attributes['password_confirmation']);

        if ($request->filled('password')) {
            $attributes['password'] = $request->input('password');
        } else {
            unset($attributes['password']);
        }

        $user->update( $attributes );

        return redirect($user->path());
    }
}
