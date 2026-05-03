<x-app-layout>
    <x-slot name="header">
        {{ __('Manajemen Club Voli') }}
    </x-slot>

    <div class="container-fluid">
        <!-- Filter & Search -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('club.index') }}" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Cari Club</label>
                        <input type="text" name="search" class="form-control" placeholder="Nama club atau kode..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control" placeholder="Filter kecamatan..." value="{{ request('kecamatan') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-2"></i>Filter</button>
                        <a href="{{ route('club.index') }}" class="btn btn-light border"><i class="bi bi-arrow-counterclockwise"></i></a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Daftar Club Terdaftar</h6>
                @if(Auth::user()->role !== 'admin_club')
                <a href="{{ route('club.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-2"></i>Registrasi Club Baru
                </a>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kode</th>
                                <th>Nama Club</th>
                                <th>Ketua</th>
                                <th>Kecamatan</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clubs as $club)
                            <tr>
                                <td class="ps-3"><code class="fw-bold">{{ $club->kode_club }}</code></td>
                                <td>
                                    <div class="fw-bold text-primary">{{ $club->nama_club }}</div>
                                    <small class="text-muted">{{ $club->nama_singkat ?? '-' }}</small>
                                </td>
                                <td>{{ $club->nama_ketua }}</td>
                                <td>{{ $club->kecamatan }}</td>
                                <td>
                                    @php
                                        $statusClass = [
                                            'aktif' => 'bg-success',
                                            'nonaktif' => 'bg-secondary',
                                            'pending' => 'bg-warning text-dark'
                                        ];
                                    @endphp
                                    <span class="badge {{ $statusClass[$club->status] ?? 'bg-secondary' }}">
                                        {{ strtoupper($club->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group">
                                        <a href="{{ route('club.show', $club->id) }}" class="btn btn-outline-info btn-sm" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('club.edit', $club->id) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if(Auth::user()->role !== 'admin_club')
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDelete('{{ route('club.destroy', $club->id) }}')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada data club.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($clubs->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $clubs->links() }}
            </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function confirmDelete(url) {
            if (confirm('Apakah Anda yakin ingin menghapus club ini? Data tidak dapat dikembalikan.')) {
                let form = document.createElement('form');
                form.action = url;
                form.method = 'POST';
                form.innerHTML = `@csrf @method('DELETE')`;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
    @endpush
</x-app-layout>
