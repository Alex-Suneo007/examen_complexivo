@extends('layouts.app')

@section('title', 'Registro')

@section('content')
<h2 class="text-2xl font-bold mb-4">Crear cuenta</h2>

<form method="POST" action="/register" class="bg-white p-6 shadow-md rounded">
    @csrf

    <label>Nombre</label>
    <input name="name" class="w-full border p-2 mb-3" required>

    <label>Email</label>
    <input type="email" name="email" class="w-full border p-2 mb-3" required>

    <label>Contraseña</label>
    <input type="password" name="password" class="w-full border p-2 mb-3" required>

    <label>Rol</label>
    <select name="role" class="w-full border p-2 mb-3">
        <option value="comprador">Comprador</option>
        <option value="productor">Productor</option>
    </select>

    <button class="bg-green-700 text-white px-4 py-2">Registrarse</button>
</form>
@endsection
