@props([
    'action',
    'label' => 'Hapus',
    'confirm' => 'Yakin ingin menghapus data ini?',
])

<form action="{{ $action }}" method="POST" class="d-inline" onsubmit="return confirm('{{ $confirm }}')">
    @csrf
    @method('DELETE')
    <button type="submit" {{ $attributes->merge(['class' => 'btn btn-danger btn-sm']) }}>
        <i class="fas fa-trash mr-1"></i> {{ $label }}
    </button>
</form>
