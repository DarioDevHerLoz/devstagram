<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowerController extends Controller
{
    //
    public function store(User $user) //User es el usuario al que se esta siguiendo Request es el usuario que va a seguir
    {
        $user->followers()->attach(Auth::user()->id);

        return back();
    }

    public function destroy(User $user) //User es el usuario al que se esta siguiendo Request es el usuario que va a seguir
    {
        $user->followers()->detach(Auth::user()->id);

        return back();
    }
}
