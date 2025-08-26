@extends('layouts.app')


@section('titulo')

    Editar Perfil: {{auth()->user()->username}}

@endsection


@section('contenido')

    <div class="md:flex md:justify-center">
        <div class="md:w-1/2 bg-white shadow p-6">
            <form action="{{route('perfil.store')}}" method="POST" enctype="multipart/form-data" class="mt-10 md:mt-0">
                @csrf
                @if (session('mensaje'))
                    <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center"> {{session('mensaje')}} </p>
                @endif
                <div class="mb-5">
                        <label for="username" class="mb-2 block uppercase text-gray-500 font-bold">Username</label>
                        <input
                        id="username"
                        name = "username"
                        type="text"
                        placeholder="Tu username"
                        class="border p-3 w-full rounded-lg @error('username') border-red-500 @enderror"
                        value="{{auth()->user()->username}}"
                    />
                    @error('username')
                        <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center"> {{$message}} </p>
                    @enderror
                    </div>

                    <div class="mb-5">
                        <label for="email" class="mb-2 block uppercase text-gray-500 font-bold">Email</label>
                            <input
                            id="email"
                            name = "email"
                            type="email"
                            placeholder="Tu email"
                            class="border p-3 w-full rounded-lg @error('email') border-red-500 @enderror"
                            value="{{auth()->user()->email}}"
                        />
                        @error('username')
                            <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center"> {{$message}} </p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="password" class="mb-2 block uppercase text-gray-500 font-bold">Passord</label>
                        <input
                            id="password"
                            name = "password"
                            type="password"
                            placeholder="Tu Password de Registro"
                            class="border p-3 w-full rounded-lg @error('password') border-red-500 @enderror"
                        />
                        @error('password')
                            <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center"> {{$message}} </p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="password_2" class="mb-2 block uppercase text-gray-500 font-bold">Nuevo Password</label>
                        <input
                            id="password_2"
                            name = "password_2"
                            type="password"
                            placeholder="Tu Nuevo Password"
                            class="border p-3 w-full rounded-lg @error('password_2') border-red-500 @enderror"
                        />
                        @error('password_2')
                            <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center"> {{$message}} </p>
                        @enderror
                    </div>

                <div class="mb-5">
                    <label for="imagen" class="mb-2 block uppercase text-gray-500 font-bold">Imagen Perfil</label>
                    <input
                        id="imagen"
                        name = "imagen"
                        type="file"
                        class="border p-3 w-full rounded-lg @error('username') border-red-500 @enderror"
                        accept=".jpg, .jpeg, .png"
                    />
                </div>
                <input 
                    type="submit"
                    value="Guardar cambios"
                    class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer 
                            uppercase font-bold w-full p-3 text-white rounded-lg"
                />
            </form>
        </div>
    </div>

@endsection

