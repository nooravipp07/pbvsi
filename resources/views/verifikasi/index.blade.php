<x-app-layout>
    <x-slot name="header">
        {{ __('Persetujuan & Verifikasi') }}
    </x-slot>

    <div class="container-fluid">
        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs mb-4" id="verifikasiTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="atlet-tab" data-bs-toggle="tab" data-bs-target="#atlet" type="button" role="tab" aria-controls="atlet" aria-selected="true">
                    <i class="bi bi-people me-2"></i>Persetujuan Atlet
                    @if($pesertas->total() > 0)
                        <span class="badge bg-danger ms-1">{{ $pesertas->total() }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="club-tab" data-bs-toggle="tab" data-bs-target="#club" type="button" role="tab" aria-controls="club" aria-selected="false">
                    <i class="bi bi-shield-shaded me-2"></i>Persetujuan Club
                    @if($clubs_pending->total() > 0)
                        <span class="badge bg-danger ms-1">{{ $clubs_pending->total() }}</span>
                    @endif
                </button>
            </li>
        </ul>

        <div class="tab-content" id="verifikasiTabsContent">
            <!-- Tab Atlet -->
            <div class="tab-pane fade show active" id="atlet" role="tabpanel" aria-labelledby="atlet-tab">
                <!-- Filter Atlet -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <form action="{{ route('verifikasi.index') }}" method="GET" class="row g-3">
                            <input type="hidden" name="tab" value="atlet">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Cari Peserta</label>
                                <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama atau No. Reg..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Club</label>
                                <select name="id_club" class="form-select form-select-sm">
                                    <option value="">Semua Club</option>
                                    @foreach($clubs as $c)
                                        <option value="{{ $c->id }}" {{ request('id_club') == $c->id ? 'selected' : '' }}>{{ $c->nama_club }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-primary btn-sm px-4"><i class="bi bi-search me-2"></i>Cari</button>
                                <a href="{{ route('verifikasi.index') }}" class="btn btn-light border btn-sm px-4"><i class="bi bi-arrow-counterclockwise"></i></a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Antrian Atlet -->
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">No. Registrasi</th>
                                        <th>Nama Peserta</th>
                                        <th>Club</th>
                                        <th>Kecamatan</th>
                                        <th>Tgl Daftar</th>
                                        <th class="text-end pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pesertas as $peserta)
                                    <tr>
                                        <td class="ps-3"><code>{{ $peserta->no_registrasi }}</code></td>
                                        <td>
                                            <div class="fw-bold">{{ $peserta->nama_lengkap }}</div>
                                            <div class="small">
                                                @php
                                                    $latestMutasi = $peserta->mutasi()->where('status', 'approved')->latest()->first();
                                                @endphp
                                                @if($latestMutasi && $latestMutasi->approved_at->diffInDays(now()) < 7)
                                                    <span class="badge bg-info text-dark">Mutasi: {{ strtoupper($latestMutasi->jenis_mutasi) }}</span>
                                                @else
                                                    <span class="badge bg-secondary">Pendaftaran Baru</span>
                                                @endif
                                            </div>
                                            <small class="text-muted">NISN: {{ $peserta->nisn ?? '-' }}</small>
                                        </td>
                                        <td>{{ $peserta->club->nama_club }}</td>
                                        <td>{{ $peserta->kecamatan }}</td>
                                        <td>{{ $peserta->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-end pe-3">
                                            <div class="btn-group">
                                                <a href="{{ route('peserta.show', $peserta->id) }}" class="btn btn-outline-info btn-sm" title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <form action="{{ route('verifikasi.setujui', $peserta->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-success btn-sm ms-1" onclick="return confirm('Setujui pendaftaran atlet ini?')">
                                                        <i class="bi bi-check-lg"></i> Setujui
                                                    </button>
                                                </form>
                                                <form action="{{ route('verifikasi.tolak', $peserta->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-danger btn-sm ms-1" onclick="return confirm('Tolak pendaftaran atlet ini?')">
                                                        <i class="bi bi-x-lg"></i> Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            Tidak ada antrian persetujuan atlet.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($pesertas->hasPages())
                    <div class="card-footer bg-white py-3">
                        {{ $pesertas->appends(['tab' => 'atlet'])->links() }}
                    </div>
                    @endif
                </div>
            </div>

            <!-- Tab Club -->
            <div class="tab-pane fade" id="club" role="tabpanel" aria-labelledby="club-tab">
                <!-- Filter Club -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <form action="{{ route('verifikasi.index') }}" method="GET" class="row g-3">
                            <input type="hidden" name="tab" value="club">
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Cari Club</label>
                                <input type="text" name="search_club" class="form-control form-control-sm" placeholder="Nama Club..." value="{{ request('search_club') }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-primary btn-sm px-4"><i class="bi bi-search me-2"></i>Cari</button>
                                <a href="{{ route('verifikasi.index') }}?tab=club" class="btn btn-light border btn-sm px-4"><i class="bi bi-arrow-counterclockwise"></i></a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Antrian Club -->
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Kode</th>
                                        <th>Nama Club</th>
                                        <th>Ketua</th>
                                        <th>Kecamatan</th>
                                        <th>Tgl Daftar</th>
                                        <th class="text-end pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($clubs_pending as $c)
                                    <tr>
                                        <td class="ps-3"><code>{{ $c->kode_club }}</code></td>
                                        <td>{{ $c->nama_club }}</td>
                                        <td>{{ $c->nama_ketua }}</td>
                                        <td>{{ $c->kecamatan }}</td>
                                        <td>{{ $c->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="text-end pe-3">
                                            <div class="btn-group">
                                                <a href="{{ route('club.show', $c->id) }}" class="btn btn-outline-info btn-sm" title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <form action="{{ route('verifikasi.club.setujui', $c->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-success btn-sm ms-1" onclick="return confirm('Setujui pendaftaran club ini?')">
                                                        <i class="bi bi-check-lg"></i> Setujui
                                                    </button>
                                                </form>
                                                <form action="{{ route('verifikasi.club.tolak', $c->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-danger btn-sm ms-1" onclick="return confirm('Tolak pendaftaran club ini?')">
                                                        <i class="bi bi-x-lg"></i> Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            Tidak ada antrian persetujuan club.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($clubs_pending->hasPages())
                    <div class="card-footer bg-white py-3">
                        {{ $clubs_pending->appends(['tab' => 'club'])->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Switch to correct tab if tab parameter is present
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');
            if (tab === 'club') {
                const clubTab = new bootstrap.Tab(document.querySelector('#club-tab'));
                clubTab.show();
            }
        });
    </script>
    @endpush
</x-app-layout>
