<x-backend title="Detail Akun">
  <div class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <h1 class="m-0">Detail Akun</h1>
      <div>
        <x-Button.Edit :href="route('backend.users.edit', $user)" />
        <x-Button.Kembali :href="route('backend.users.index')" />
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <table class="table table-bordered">
            <tr><th width="200">Nama</th><td>{{ $user->name }}</td></tr>
            <tr><th>Email</th><td>{{ $user->email }}</td></tr>
            <tr><th>Role</th><td><span class="badge badge-primary">{{ $user->role }}</span></td></tr>
            <tr><th>Dibuat Pada</th><td>{{ $user->created_at?->format('d M Y H:i') }}</td></tr>
          </table>
        </div>
      </div>
    </div>
  </section>
</x-backend>
