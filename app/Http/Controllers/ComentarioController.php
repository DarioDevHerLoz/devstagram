<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    public function store(Request $request, User $user, Post $post){
      //validar
      $request->validate([
        'comentario' => 'required|max:255'
      ]);
      //almacenar el resultado
      Comentario::create([
        'user_id' => Auth::user()->id, //Usuario authenticado que comento
        'post_id' => $post->id,
        'comentario' => $request->comentario,
      ]);

      //Imprimir un msj
      return back()->with('mensaje', 'Comentario Realizado Correctamente');
    }
}
