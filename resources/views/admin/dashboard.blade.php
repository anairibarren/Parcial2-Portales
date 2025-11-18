@extends('layouts.admin')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Bienvenido, {{ auth()->user()->name }}</h2>
    <p>Este es tu panel de administrador.</p>
@endsection
