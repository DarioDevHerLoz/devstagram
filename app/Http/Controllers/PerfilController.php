<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PerfilController extends Controller
{
    use AuthorizesRequests;
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        return view('perfil.index');
    }

    public function store(Request $request)
    {
        $request->request->add(['username' => Str::slug($request->username),]);

        $request->validate([
            'username' => ['required', 'unique:users,username,'. Auth::user()->id,'min:3', 'max:20','not_in:twitter, editar-perfil'], //Para obligar a que tenga un nombre en especifico 'in: CLIENTE,PROVEEDOR'
            'email' => ['required','email','unique:users,email,'. Auth::user()->id,'max:60'],
            'password' => ['required'],
            'password_2' => ['nullable', 'min:6'],
        ]);

        if($request->imagen){
            $imagen = $request->file('imagen');
            $nombreImagen = Str::uuid() . "." . $imagen->extension();

            $imagenServidor = Image::read($imagen);
            $imagenServidor->cover(1000, 1000 );

            $imagenPath = public_path('perfiles') . '/' . $nombreImagen;
            $imagenServidor->save($imagenPath);
        } 

        //validar que el password se el mismo que el anterior
        if(!(Auth::attempt($request->only('email','password')))){
            return back()->with('mensaje','Credenciales Incorrectas');
        }
        //Guardar cambios
        $usuario = User::find(Auth::user()->id);
        $usuario->username = $request->username;
        $usuario->email = $request->email;
        $usuario->imagen = $nombreImagen ?? Auth::user()->id ?? null;
        $usuario->password = $request->password_2 ?? $usuario->password;
        $usuario->save();

        //Redireccionar
        return redirect()->route('posts.index',$usuario->username);
    }
}
