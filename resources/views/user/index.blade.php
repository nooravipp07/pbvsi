<x-app-layout>
    <x-slot name="header">
        {{ __('Manajemen Pengguna') }}
    </x-slot>

    <div class="container-fluid">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Daftar Pengguna Sistem</h6>
                @if(Auth::user()->role === 'superadmin')
                <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-person-plus-fill me-2"></i>Tambah User
                </a>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Club</th>
                                <th>Status</th>
                                <th>Login Terakhir</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold">{{ $user->name }}</div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->role === 'superadmin')
                                        <span class="badge bg-danger">SUPERADMIN</span>
                                    @elseif($user->role === 'admin_pengcab')
                                        <span class="badge bg-primary">ADMIN PENGCAB</span>
                                    @else
                                        <span class="badge bg-info text-dark">ADMIN CLUB</span>
                                    @endif
                                </td>
                                <td>{{ $user->club->nama_club ?? '-' }}</td>
                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success">AKTIF</span>
                                    @else
                                        <span class="badge bg-secondary">NONAKTIF</span>
                                    @endif
                                </td>
                                <td class="small">{{ $user->last_login ? $user->last_login->diffForHumans() : '-' }}</td>
                                <td class="text-end pe-3">
                                    @if(Auth::user()->role === 'superadmin')
                                    <div class="btn-group">
                                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('user.toggle-active', $user->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-outline-{{ $user->is_active ? 'warning' : 'success' }} btn-sm ms-1" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="bi bi-power"></i>
                                            </button>
                                        </form>
                                    </div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada pengguna.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($users->hasPages())
            <div class="card-footer bg-white">
                {{ $users->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
