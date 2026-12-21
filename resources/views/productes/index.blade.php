@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Productes @isset($plataforma) de {{ $plataforma->value }} @endisset @isset($categoria) de {{ $categoria->nom }} @endisset</h1>

    </div>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>SKU</th>
            <th>Nom</th>
            <th>Plataforma</th>
            <th>Categoria</th>
            <th class="text-end">Preu</th>

        </tr>
        </thead>
        <tbody>
        @forelse ($productes as $producte)
            <tr>
                <td>{{ $producte->sku }}</td>
                <td>{{ $producte->nom }}</td>
                <td><a href="{{ route('productes.plataforma', $producte->plataforma) }}">{{ $producte->plataforma->value}}</a></td>
                <td><a href="{{ route('productes.categoria', $producte->categoria) }}"> {{ $producte->categoria?->nom ?? '-' }}</a></td>
                <td class="text-end">{{ number_format($producte->preu_venda, 2, ',', '.') }} €</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-muted">No hi ha cap Producte.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
