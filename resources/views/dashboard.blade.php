<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistik Utama -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 bg-primary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase small opacity-75">Atlet Aktif</h6>
                                    <h2 class="display-6 fw-bold mb-0">{{ number_format($stats['atlet_aktif']) }}</h2>
                                </div>
                                <i class="bi bi-people fs-1 opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if(Auth::user()->role !== 'admin_club')
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase small opacity-75">Club Terdaftar</h6>
                                    <h2 class="display-6 fw-bold mb-0">{{ number_format($stats['total_club']) }}</h2>
                                </div>
                                <i class="bi bi-shield-shaded fs-1 opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase small opacity-75">Total Atlet</h6>
                                    <h2 class="display-6 fw-bold mb-0">{{ number_format($stats['total_atlet']) }}</h2>
                                </div>
                                <i class="bi bi-person-badge fs-1 opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="col-md-3">
                    <div class="card shadow-sm border-0 bg-warning text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase small opacity-75">Pending Approval</h6>
                                    <h2 class="display-6 fw-bold mb-0">{{ number_format($stats['atlet_pending']) }}</h2>
                                </div>
                                <i class="bi bi-hourglass-split fs-1 opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm border-0 bg-danger text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-uppercase small opacity-75">Mutasi Pending</h6>
                                    <h2 class="display-6 fw-bold mb-0">{{ number_format($stats['mutasi_pending']) }}</h2>
                                </div>
                                <i class="bi bi-arrow-left-right fs-1 opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if(in_array(Auth::user()->role, ['superadmin', 'admin_pengcab']))
            <!-- Antrian Verifikasi (Admin Only) -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold">Antrian Atlet Baru</h6>
                            <a href="{{ route('verifikasi.index') }}" class="btn btn-link btn-sm p-0">Lihat Semua</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Nama</th>
                                            <th>Club</th>
                                            <th class="text-end pe-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($pendingPesertas as $p)
                                        <tr>
                                            <td class="ps-3">{{ $p->nama_lengkap }}</td>
                                            <td>{{ $p->club->nama_club }}</td>
                                            <td class="text-end pe-3">
                                                <form action="{{ route('verifikasi.setujui', $p->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="3" class="text-center py-3 text-muted small">Kosong</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold">Antrian Club Baru</h6>
                            <a href="{{ route('verifikasi.index') }}?tab=club" class="btn btn-link btn-sm p-0">Lihat Semua</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Nama Club</th>
                                            <th>Kecamatan</th>
                                            <th class="text-end pe-3">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($pendingClubs as $c)
                                        <tr>
                                            <td class="ps-3">{{ $c->nama_club }}</td>
                                            <td>{{ $c->kecamatan }}</td>
                                            <td class="text-end pe-3">
                                                <form action="{{ route('verifikasi.club.setujui', $c->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="3" class="text-center py-3 text-muted small">Kosong</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Grafik -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold">Distribusi Peserta per Kecamatan</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="kecamatanChart" style="min-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold">Posisi Bermain</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="posisiChart" style="min-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Chart Kecamatan
        const ctxKecamatan = document.getElementById('kecamatanChart').getContext('2d');
        new Chart(ctxKecamatan, {
            type: 'bar',
            data: {
                labels: {!! json_encode($kecamatanData->pluck('kecamatan')) !!},
                datasets: [{
                    label: 'Jumlah Atlet',
                    data: {!! json_encode($kecamatanData->pluck('total')) !!},
                    backgroundColor: 'rgba(13, 110, 253, 0.7)',
                    borderColor: 'rgb(13, 110, 253)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        // Chart Posisi
        const ctxPosisi = document.getElementById('posisiChart').getContext('2d');
        new Chart(ctxPosisi, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($posisiData->pluck('posisi_bermain')) !!},
                datasets: [{
                    data: {!! json_encode($posisiData->pluck('total')) !!},
                    backgroundColor: [
                        '#0d6efd', '#198754', '#ffc107', '#dc3545', '#6610f2', '#6f42c1', '#d63384'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
    @endpush
</x-app-layout>
