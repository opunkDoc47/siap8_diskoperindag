@props([
    'icon' => 'event',
    'iconBg' => 'bg-surface-container-high text-on-surface',
    'label' => '',
    'value' => '',
])

<div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl shadow-[0_2px_12px_rgba(0,0,0,0.03)] p-padding-card flex items-center gap-4">
    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 {{ $iconBg }}">
        <span class="material-symbols-outlined text-[24px]">{{ $icon }}</span>
    </div>
    <div class="min-w-0">
        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider truncate">{{ $label }}</p>
        <p class="font-headline-lg text-headline-lg text-on-surface mt-1">{{ $value }}</p>
    </div>
</div>
