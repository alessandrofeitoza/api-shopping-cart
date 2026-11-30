@extends('layouts.app')

@section('title', 'Início')
@section('page-title', 'Início')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Bem-vindo</h1>
        <p class="text-body-secondary mb-0">Painel do {{ config('app.name') }}. Use o menu lateral para navegar.</p>
    </div>

    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <x-stat-card label="Produtos" icon="bi-box-seam" color="primary" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-stat-card label="Categorias" icon="bi-tags" color="success" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-stat-card label="Carrinhos" icon="bi-cart3" color="warning" />
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <x-stat-card label="Pedidos" icon="bi-receipt" color="info" />
        </div>
    </div>
@endsection
