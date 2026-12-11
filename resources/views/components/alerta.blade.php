@props(['tipo' => 'info'])

<div class="alerta alerta-{{ $tipo }}">
    {{ $slot }}
</div>