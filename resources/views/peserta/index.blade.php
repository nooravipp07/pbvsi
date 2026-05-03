<x-app-layout>
    <x-slot name="header">
        {{ __('Manajemen Peserta Didik / Atlet') }}
    </x-slot>

    <div class="container-fluid">
        <!-- Filter & Search -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('peserta.index') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Cari Atlet</label>
                        <input type="text" name="search" class="form-control" placeholder="Nama, No. Reg, atau NISN..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Club</label>
                        <select name="id_club" class="form-select">
                            <option value="">Semua Club</option>
                            @foreach($clubs as $club)
                                <option value="{{ $club->id }}" {{ request('id_club') == $club->id ? 'selected' : '' }}>{{ $club->nama_club }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Posisi</label>
                        <select name="posisi" class="form-select">
                            <option value="">Semua</option>
                            @foreach(['Setter', 'Libero', 'Outside Spiker', 'Middle Blocker', 'Opposite'] as $p)
                                <option value="{{ $p }}" {{ request('posisi') == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
                        <a href="{{ route('peserta.index') }}" class="btn btn-light border"><i class="bi bi-arrow-counterclockwise"></i></a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Daftar Atlet PBVSI</h6>
                <a href="{{ route('peserta.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-person-plus-fill me-2"></i>Tambah Atlet Baru
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No. Registrasi</th>
                                <th>Nama Lengkap</th>
                                <th>Club</th>
                                <th>Posisi</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pesertas as $peserta)
                            <tr>
                                <td class="ps-3"><code>{{ $peserta->no_registrasi }}</code></td>
                                <td>
                                    <div class="fw-bold">{{ $peserta->nama_lengkap }}</div>
                                    <small class="text-muted">NISN: {{ $peserta->nisn ?? '-' }}</small>
                                </td>
                                <td>{{ $peserta->club->nama_club }}</td>
                                <td>{{ $peserta->posisi_bermain ?? '-' }}</td>
                                <td>
                                    @if($peserta->status == 'aktif')
                                        <span class="badge bg-success">AKTIF</span>
                                    @elseif($peserta->status == 'pending')
                                        <span class="badge bg-warning">PENDING</span>
                                    @elseif($peserta->status == 'keluar')
                                        <span class="badge bg-danger">KELUAR</span>
                                    @elseif($peserta->status == 'pindah')
                                        <span class="badge bg-info text-dark">PINDAH</span>
                                    @elseif($peserta->status == 'pinjam')
                                        <span class="badge bg-warning text-dark">PINJAM</span>
                                    @else
                                        <span class="badge bg-secondary">NONAKTIF</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group">
                                        {{-- Sembunyikan Detail & Aksi jika status Keluar/Pindah --}}
                                        @if(!in_array($peserta->status, ['keluar', 'pindah']))
                                            <a href="{{ route('peserta.show', $peserta->id) }}" class="btn btn-outline-info btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('peserta.edit', $peserta->id) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            
                                            {{-- Hanya Superadmin & Admin Pengcab yang bisa cetak KTA --}}
                                            @if($peserta->status == 'aktif' && in_array(Auth::user()->role, ['superadmin', 'admin_pengcab']))
                                            <a href="{{ route('peserta.cetak-kta', $peserta->id) }}" class="btn btn-outline-success btn-sm" title="Cetak KTA">
                                                <i class="bi bi-card-image"></i>
                                            </a>
                                            @endif

                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDelete('{{ route('peserta.destroy', $peserta->id) }}')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @else
                                            <span class="text-muted small italic">History Only</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada data atlet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($pesertas->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $pesertas->links() }}
            </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function confirmDelete(url) {
            if (confirm('Apakah Anda yakin ingin menghapus data atlet ini?')) {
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
