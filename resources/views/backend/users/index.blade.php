<x-backend title="Manajemen Akun">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Manajemen Akun Admin</h1>
      <x-Button.TambahButton :href="route('backend.users.create')" label="Tambah Akun" />
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <form method="GET" class="form-inline">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm mr-2" placeholder="Cari nama / email...">
            <button type="submit" class="btn btn-sm btn-secondary">Cari</button>
          </form>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table table-hover text-nowrap">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Dibuat</th>
                <th width="220">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($users as $user)
                <tr>
                  <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                  <td>{{ $user->name }}</td>
                  <td>{{ $user->email }}</td>
                  <td>
                    <span class="badge badge-{{ $user->role === 'super_admin' ? 'primary' : 'info' }}">{{ $user->role }}</span>
                  </td>
                  <td>{{ $user->created_at?->format('d M Y') }}</td>
                  <td>
                    <x-Button.Lihat :href="route('backend.users.show', $user)" />
                    <x-Button.Edit :href="route('backend.users.edit', $user)" />
                    <x-Button.Hapus :action="route('backend.users.destroy', $user)" />
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada data akun.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="card-footer">{{ $users->links() }}</div>
      </div>
    </div>
  </section>
</x-backend>
