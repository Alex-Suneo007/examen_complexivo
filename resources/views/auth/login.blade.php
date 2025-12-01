@extends('layouts.app')

@section('title', 'Login')

@section('content')
<h2 class="text-2xl font-bold mb-4">Iniciar sesión</h2>

<form method="POST" action="/login" class="bg-white p-6 shadow-md rounded">
    @csrf

    <label>Email</label>
    <input type="email" name="email" class="w-full border p-2 mb-3">

    <label>Contraseña</label>
    <input type="password" name="password" class="w-full border p-2 mb-3">

    <button class="bg-green-700 text-white px-4 py-2">Ingresar</button>
</form>
@endsection
