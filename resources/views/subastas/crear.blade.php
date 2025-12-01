@extends('layouts.app')

@section('title','Crear Subasta')

@section('content')
<h2 class="text-2xl font-bold mb-4">Crear Subasta</h2>

<form method="POST" action="/subastas" class="bg-white p-6 shadow">
    @csrf

    <label>Lote</label>
    <select name="lote_id" class="border w-full p-2 mb-3">
        @foreach($lotes as $l)
            <option value="{{ $l->id }}">{{ $l->nombre }}</option>
        @endforeach
    </select>

    <label>Precio base</label>
    <input name="precio_base" class="border w-full p-2 mb-3">

    <label>Inicio</label>
    <input type="datetime-local" name="inicio" class="border w-full p-2 mb-3">

    <label>Fin</label>
    <input type="datetime-local" name="fin" class="border w-full p-2 mb-3">

    <button class="bg-green-700 text-white px-4 py-2">Crear Subasta</button>
</form>
@endsection
