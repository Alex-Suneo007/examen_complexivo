@extends('layouts.app')

@section('title','Publicar lote')

@section('content')
<h2 class="text-2xl font-bold mb-4">Publicar Nuevo Lote</h2>

<form class="bg-white p-6 shadow" method="POST" action="/lotes">
    @csrf

    <label>Nombre</label>
    <input name="nombre" class="border w-full p-2 mb-3">

    <label>Descripción</label>
    <textarea name="descripcion" class="border w-full p-2 mb-3"></textarea>

    <label>Cantidad</label>
    <input name="cantidad" class="border w-full p-2 mb-3">

    <label>Unidad</label>
    <input name="unidad" class="border w-full p-2 mb-3">

    <button class="bg-green-700 text-white px-4 py-2">Guardar</button>
</form>
@endsection
