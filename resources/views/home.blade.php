@extends('layouts.app') {{--Directivas para incluir archivos en bladee directamente apuntan a views--}}

@section('titulo')
    Pagina Principal {{--Va a inyeectar el nombre dentro del yield een eel archivo layouts/app.blade.php en la linea aprox14 --}}
@endsection

@section('contenido')
    <x-listar-post :posts="$posts" />
@endsection


