@props([
    'href' => '#',
    'label' => 'Lihat',
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn btn-info btn-sm']) }}>
    <i class="fas fa-eye mr-1"></i> {{ $label }}
</a>
