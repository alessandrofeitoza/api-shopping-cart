@props(['label', 'value' => '—', 'icon' => 'bi-circle', 'color' => 'primary'])

<div {{ $attributes->merge(['class' => 'card border-0 shadow-sm h-100']) }}>
    <div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon rounded-3 bg-{{ $color }}-subtle text-{{ $color }}-emphasis">
            <i class="bi {{ $icon }}"></i>
        </div>
        <div>
            <div class="small text-body-secondary">{{ $label }}</div>
            <div class="fs-4 fw-semibold">{{ $value }}</div>
        </div>
    </div>
</div>
