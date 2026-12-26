@props([
    'href' => '#',
    'label' => 'Edit',
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn btn-warning btn-sm']) }}>
    <i class="fas fa-edit mr-1"></i> {{ $label }}
</a>
