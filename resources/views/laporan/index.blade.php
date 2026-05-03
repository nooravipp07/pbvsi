<x-app-layout>
    <x-slot name="header">
        {{ __('Laporan & Statistik Peserta') }}
    </x-slot>

    <div class="container-fluid">
        <!-- Filter Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-filter-right me-2"></i>Filter Laporan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('laporan.index') }}" method="GET" id="filter-form">
                    <div class="row g-3">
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
                            <label class="form-label small fw-bold">Kecamatan</label>
                            <input type="text" name="kecamatan" class="form-control" value="{{ request('kecamatan') }}" placeholder="Cari kecamatan...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">Posisi</label>
                            <select name="posisi" class="form-select">
                                <option value="">Semua Posisi</option>
                                @foreach(['Setter', 'Libero', 'Outside Spiker', 'Middle Blocker', 'Opposite'] as $p)
                                    <option value="{{ $p }}" {{ request('posisi') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Rentang Tanggal Daftar</label>
                            <div class="input-group">
                                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                                <span class="input-group-text small">s/d</span>
                                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-between align-items-center mt-4">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search me-2"></i>Tampilkan
                                </button>
                                <a href="{{ route('laporan.index') }}" class="btn btn-light border">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                                </a>
                            </div>
                            <div class="btn-group">
                                <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="bi bi-download me-2"></i>Export Laporan
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                    <li><a class="dropdown-item" href="#" onclick="exportData('{{ route('laporan.excel') }}')"><i class="bi bi-file-earmark-excel me-2 text-success"></i> Excel (.xlsx)</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="exportData('{{ route('laporan.csv') }}')"><i class="bi bi-file-earmark-spreadsheet me-2 text-info"></i> CSV (.csv)</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="exportData('{{ route('laporan.pdf') }}')"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i> PDF (.pdf)</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Preview -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No. Registrasi</th>
                                <th>Nama Lengkap</th>
                                <th>NISN</th>
                                <th>Club</th>
                                <th>Kecamatan</th>
                                <th>Posisi</th>
                                <th>Tgl. Daftar</th>
                                <th>Status</th>
                                <th class="pe-3">Masa Berlaku</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pesertas as $peserta)
                            <tr>
                                <td class="ps-3"><code>{{ $peserta->no_registrasi }}</code></td>
                                <td class="fw-bold">{{ $peserta->nama_lengkap }}</td>
                                <td>{{ $peserta->nisn ?: '-' }}</td>
                                <td>{{ $peserta->club->nama_club }}</td>
                                <td>{{ $peserta->kecamatan }}</td>
                                <td>{{ $peserta->posisi_bermain ?: '-' }}</td>
                                <td>{{ $peserta->tgl_registrasi->format('d/m/Y') }}</td>
                                <td>
                                    @if($peserta->status == 'aktif')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">AKTIF</span>
                                    @elseif($peserta->status == 'pending')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">PENDING</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">NONAKTIF</span>
                                    @endif
                                </td>
                                <td class="pe-3">{{ $peserta->tgl_berlaku_sd->format('d/m/Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">Data tidak ditemukan untuk filter ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($pesertas->hasPages())
            <div class="card-footer bg-white">
                {{ $pesertas->links() }}
            </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function exportData(url) {
            const form = document.getElementById('filter-form');
            const originalAction = form.action;
            const originalMethod = form.method;
            
            form.action = url;
            form.method = 'GET';
            form.submit();
            
            // Restore form for normal filtering
            form.action = originalAction;
            form.method = originalMethod;
        }
    </script>
    @endpush
</x-app-layout>
