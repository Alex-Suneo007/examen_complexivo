@extends('layouts.app')

@section('title', 'Subastas')

@section('content')
<h2 class="text-2xl font-bold mb-4">Subastas Activas</h2>

<div class="grid grid-cols-3 gap-6">
@foreach($subastas as $s)
    <div class="bg-white shadow p-4 rounded">

        <h3 class="font-bold text-lg">{{ $s->lote->nombre }}</h3>

        <p class="text-gray-600">Precio base: ${{ $s->precio_base }}</p>
        <p>Fin: {{ $s->fin }}</p>

        <a href="/subastas/{{ $s->id }}" class="mt-3 inline-block text-white bg-green-700 px-4 py-1">
            Ver Subasta
        </a>
    </div>
@endforeach
</div>
@endsection
