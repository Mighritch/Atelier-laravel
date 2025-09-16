@props(['type' => 'info'])

@php
    $classes = [
        'success' => 'alert-success',
        'error' => 'alert-error',
        'info' => 'alert-info',
        'warning' => 'alert-warning'
    ][$type] ?? 'alert-info';
@endphp

<div {{ $attributes->merge(['class' => "alert {$classes}"]) }}>
    <div class="alert__icon">
        @switch($type)
            @case('success')
                ✓
                @break
            @case('error')
                ⚠
                @break
            @case('warning')
                !
                @break
            @default
                ℹ
        @endswitch
    </div>
    <div class="alert__content">
        {{ $slot }}
    </div>
</div>