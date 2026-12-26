@props([
    'href' => url()->previous(),
    'label' => 'Kembali',
])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn btn-secondary btn-sm']) }}>
    <i class="fas fa-arrow-left mr-1"></i> {{ $label }}
</a>
