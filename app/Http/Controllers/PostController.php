<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class PostController extends Controller
{
    use AuthorizesRequests;
    public function __construct()
    {
        $this->middleware('auth')->except(['show','index']);
    }
    //
    public function index(User $user)
    {
        $post = Post::where('user_id', $user->id)->latest()->paginate(20);

        return view('layouts.dashboard',[
            'user' => $user,
            'posts' => $post
        ]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'imagen' => 'required'
        ]);

        // Post::create([
        //     'titulo' => $request->titulo,
        //     'descripcion' => $request->descripcion,
        //     'user_id' => Auth::user()->id,
        //     'imagen' => $request->imagen
        // ]);

        //Otra forma de insertar en la bd
        // $post = new Post();
        // $post->titulo = $request->titulo;
        // $post->descripcion = $request->descripcion;
        // $post->user_id = Auth::user()->id;
        // $post->imagen = $request->imagen;
        //$post->save();

        $request->user()->posts()->create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'user_id' => Auth::user()->id,
            'imagen' => $request->imagen            
        ]);

        return redirect()->route('posts.index', Auth::user()->username);
    }

    public function show(User $user,Post $post)
    {
        return view('posts.show',[
            'post' => $post,
            'user' => $user
        ]);
    }

    public function destroy(Post $post)
    {
        //Una forma de hacerlo
        // if($post->user_id === Auth::user()->id){
        //     dd('si es la misma persona');
        // }else {
        //     dd('No es la misma persona');
        // }

        $this->authorize('delete', $post);
        $post->delete();

        //Eliminar la imagen
        $imagen_path = public_path('uploads/'. $post->imagen);
        if(File::exists($imagen_path)){
            unlink($imagen_path);
        }

        return redirect()->route('posts.index', Auth::user()->username);
    }
}
