@php
    // Itens do menu lateral. Por enquanto os links não levam a lugar nenhum (href="#").
    // Quando as telas existirem, troque 'url' por route('nome.da.rota') e
    // 'active' por request()->routeIs('nome.da.rota*').
    $menu = [
        ['label' => 'Início', 'icon' => 'bi-house-door', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Produtos', 'icon' => 'bi-box-seam', 'url' => '#', 'active' => false],
        ['label' => 'Categorias', 'icon' => 'bi-tags', 'url' => '#', 'active' => false],
        ['label' => 'Carrinhos', 'icon' => 'bi-cart3', 'url' => '#', 'active' => false],
        ['label' => 'Pedidos', 'icon' => 'bi-receipt', 'url' => '#', 'active' => false],
        ['label' => 'Usuários', 'icon' => 'bi-people', 'url' => '#', 'active' => false],
    ];
@endphp

<aside id="appSidebar" class="app-sidebar offcanvas-lg offcanvas-start text-bg-dark" tabindex="-1" aria-labelledby="appSidebarLabel">
    <div class="offcanvas-header border-bottom border-secondary">
        <a href="{{ route('home') }}" id="appSidebarLabel" class="d-flex align-items-center gap-2 text-white text-decoration-none fs-5 fw-semibold">
            <i class="bi bi-bag-check-fill"></i>
            <span>{{ config('app.name') }}</span>
        </a>
        <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Fechar"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column p-3">
        <ul class="nav nav-pills flex-column gap-1 w-100">
            @foreach ($menu as $item)
                <li class="nav-item">
                    <a href="{{ $item['url'] }}"
                       class="nav-link d-flex align-items-center gap-2 {{ $item['active'] ? 'active' : 'text-white-50' }}"
                       @if ($item['active']) aria-current="page" @endif>
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</aside>
