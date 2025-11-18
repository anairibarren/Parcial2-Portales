@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-10">

    <h1 class="text-2xl font-bold mb-6">Listado de Posts</h1>

    <a href="{{ route('posts.create') }}"
       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Crear nuevo Post
    </a>

    <table class="w-full mt-6 border border-gray-300 text-left">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-2 px-3 border">ID</th>
                <th class="py-2 px-3 border">Título</th>
                <th class="py-2 px-3 border">Categoría</th>
                <th class="py-2 px-3 border">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <td class="py-2 px-3 border">{{ $post->id }}</td>
                    <td class="py-2 px-3 border">{{ $post->title }}</td>
                    <td class="py-2 px-3 border">{{ $post->category }}</td>
                    <td class="py-2 px-3 border flex gap-2">
                        
                        <a href="{{ route('posts.edit', $post) }}"
                           class="text-blue-600 hover:underline">
                            Editar
                        </a>

                        <form action="{{ route('posts.destroy', $post) }}" method="POST"
                              onsubmit="return confirm('¿Eliminar este post?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Eliminar</button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection