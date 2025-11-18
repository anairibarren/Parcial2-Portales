@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">

    <h1 class="text-xl font-bold mb-6">Crear nuevo Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-medium">Título</label>
            <input type="text" name="title" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Slug</label>
            <input type="text" name="slug" class="w-full border rounded p-2">
        </div>

        <div class="mb-4">
            <label class="block font-medium">Extracto</label>
            <textarea name="excerpt" class="w-full border rounded p-2" rows="2"></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Contenido</label>
            <textarea name="content" class="w-full border rounded p-2" rows="5"></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Categoría</label>
            <input type="text" name="category" class="w-full border rounded p-2">
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            Guardar
        </button>

    </form>

</div>
@endsection