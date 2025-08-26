<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    //
    public function index () 
    {
        return view('auth.register'); //Toma como parametro eel nombre de la vista
    }

    public function store(Request $request) 
    {
        //dd($request->get('username'));

        //Modificar el Request
        $request->request->add(['username' => Str::slug($request->username),]);
        //Validacion
        $request->validate([
            'name' => 'required|min:5|max:30',
            'username' => 'required|unique:users|min:3|max:20',
            'email'=>'required|email|unique:users|max:60',
            'password' => 'required|confirmed|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        //Authenticar usuario
        Auth::attempt($request->only('email','password'));

        //redireccionar al usuario:
        return redirect()->route('posts.index', [Auth::user()->username]);
    }
}
