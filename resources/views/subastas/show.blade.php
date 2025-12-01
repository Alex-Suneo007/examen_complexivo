@extends('layouts.app')

@section('title', 'Subasta')

@section('content')
<h2 class="text-2xl font-bold mb-4">Subasta: {{ $subasta->lote->nombre }}</h2>

<div class="bg-white p-4 shadow rounded">

    <p><b>Precio base:</b> ${{ $subasta->precio_base }}</p>
    <p><b>Finaliza:</b> {{ $subasta->fin }}</p>

    <hr class="my-4">

    <h3 class="font-bold text-lg">Ofertas:</h3>

    <ul id="listaOfertas" class="mb-4">
        @foreach($subasta->ofertas as $of)
            <li>{{ $of->usuario->name }} - ${{ $of->monto }}</li>
        @endforeach
    </ul>

    @if(auth()->user()->role == 'comprador')
    <form method="POST" action="/subastas/{{ $subasta->id }}/ofertas">
        @csrf
        <input type="number" name="monto" step="0.01" 
            class="border p-2" placeholder="Tu oferta">
        <button class="bg-green-700 text-white px-4 py-2">Ofertar</button>
    </form>
    @endif
</div>

<script>
import Echo from "laravel-echo";

window.Echo.channel("subasta-{{ $subasta->id }}")
    .listen("NuevaOfertaEvent", (e) => {
        const li = document.createElement("li");
        li.textContent = `${e.oferta.usuario.name} - $${e.oferta.monto}`;
        document.getElementById("listaOfertas").appendChild(li);
    });
</script>
@endsection
