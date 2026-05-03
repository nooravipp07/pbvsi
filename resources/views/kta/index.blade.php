<x-app-layout>
    <x-slot name="header">
        {{ __('Manajemen KTA (Kartu Tanda Anggota)') }}
    </x-slot>

    <div class="container-fluid">
        <!-- Antrian Cetak KTA -->
        @if($antrianCetak->count() > 0)
        <div class="card shadow-sm mb-4 border-success">
            <div class="card-header bg-success text-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-printer me-2"></i>Antrian Cetak KTA (Atlet Aktif)</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Nama Atlet</th>
                                <th>Club</th>
                                <th>No. Registrasi</th>
                                <th>Kecamatan</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($antrianCetak as $atlet)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold">{{ $atlet->nama_lengkap }}</div>
                                </td>
                                <td>{{ $atlet->club->nama_club }}</td>
                                <td><code>{{ $atlet->no_registrasi }}</code></td>
                                <td>{{ $atlet->kecamatan }}</td>
                                <td class="text-end pe-3">
                                    <form action="{{ route('kta.store') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="id_peserta" value="{{ $atlet->id }}">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="bi bi-card-checklist me-1"></i> Terbitkan KTA
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- Filter Riwayat -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('kta.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Filter Club</label>
                        <select name="id_club" class="form-select">
                            <option value="">Semua Club</option>
                            @foreach($clubs as $club)
                                <option value="{{ $club->id }}" {{ request('id_club') == $club->id ? 'selected' : '' }}>{{ $club->nama_club }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Status KTA</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="valid" {{ request('status') == 'valid' ? 'selected' : '' }}>Valid</option>
                            <option value="kadaluarsa" {{ request('status') == 'kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
                            <option value="dicabut" {{ request('status') == 'dicabut' ? 'selected' : '' }}>Dicabut</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-filter me-2"></i>Filter Riwayat</button>
                        <a href="{{ route('kta.index') }}" class="btn btn-light border"><i class="bi bi-arrow-counterclockwise"></i></a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Riwayat KTA -->
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2"></i>Riwayat KTA Terbit</h6>
                <button type="button" class="btn btn-outline-success btn-sm" onclick="document.getElementById('form-cetak-masal').submit()">
                    <i class="bi bi-printer me-2"></i>Cetak Masal (Terpilih)
                </button>
            </div>
            <div class="card-body p-0">
                <form id="form-cetak-masal" action="{{ route('kta.cetak-masal') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="40" class="ps-3">
                                        <input type="checkbox" class="form-check-input" id="check-all">
                                    </th>
                                    <th>No. KTA</th>
                                    <th>Nama Peserta</th>
                                    <th>Club</th>
                                    <th>Tgl Terbit</th>
                                    <th>Berlaku s/d</th>
                                    <th>Status</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ktaLogs as $kta)
                                <tr>
                                    <td class="ps-3">
                                        <input type="checkbox" name="ids[]" value="{{ $kta->id }}" class="form-check-input check-item">
                                    </td>
                                    <td><code class="fw-bold">{{ $kta->no_kta }}</code></td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $kta->peserta->nama_lengkap }}</div>
                                        <small class="text-muted">{{ $kta->peserta->no_registrasi }}</small>
                                    </td>
                                    <td>{{ $kta->peserta->club->nama_club }}</td>
                                    <td>{{ $kta->tgl_terbit->format('d/m/Y') }}</td>
                                    <td>{{ $kta->tgl_berlaku->format('d/m/Y') }}</td>
                                    <td>
                                        @if($kta->status_kta == 'valid')
                                            <span class="badge bg-success">Valid</span>
                                        @elseif($kta->status_kta == 'kadaluarsa')
                                            <span class="badge bg-danger">Kadaluarsa</span>
                                        @else
                                            <span class="badge bg-secondary">Dicabut</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group">
                                            <a href="{{ route('kta.download', $kta->id) }}" class="btn btn-outline-primary btn-sm" title="Download PDF">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            @if($kta->status_kta == 'valid')
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmRevoke('{{ route('kta.revoke', $kta->id) }}')" title="Cabut KTA">
                                                <i class="bi bi-slash-circle"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">Belum ada KTA yang diterbitkan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            @if($ktaLogs->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $ktaLogs->links() }}
            </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        // Checkbox All
        document.getElementById('check-all').addEventListener('change', function() {
            document.querySelectorAll('.check-item').forEach(cb => cb.checked = this.checked);
        });

        function confirmRevoke(url) {
            if (confirm('Apakah Anda yakin ingin mencabut KTA ini? KTA yang dicabut tidak akan valid saat di-scan.')) {
                let form = document.createElement('form');
                form.action = url;
                form.method = 'POST';
                form.innerHTML = `@csrf @method('PATCH')`;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
    @endpush
</x-app-layout>
