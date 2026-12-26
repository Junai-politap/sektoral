@props([
    'href' => '#',
    'label' => 'Tambah',
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn btn-primary btn-sm']) }}>
    <i class="fas fa-plus mr-1"></i> {{ $label }}
</a>
