<x-app-layout>
    <x-slot name="header">
        {{ __('Detail Club: ' . $club->nama_club) }}
    </x-slot>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <!-- Informasi Club -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-info-circle me-2"></i>Informasi Club</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Kode Club</label>
                                <p class="form-control-plaintext">{{ $club->kode_club }}</p>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Nama Club</label>
                                <p class="form-control-plaintext">{{ $club->nama_club }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Singkat</label>
                                <p class="form-control-plaintext">{{ $club->nama_singkat ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Ketua</label>
                                <p class="form-control-plaintext">{{ $club->nama_ketua }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kecamatan</label>
                                <p class="form-control-plaintext">{{ $club->kecamatan }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">No. Telepon</label>
                                <p class="form-control-plaintext">{{ $club->no_telp_club ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal Berdiri</label>
                                <p class="form-control-plaintext">{{ $club->tgl_berdiri ? \Carbon\Carbon::parse($club->tgl_berdiri)->format('d/m/Y') : '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Status</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-{{ $club->status == 'aktif' ? 'success' : 'danger' }}">
                                        {{ ucfirst($club->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alamat & Informasi Tambahan -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-geo-alt me-2"></i>Alamat & Informasi Tambahan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Alamat Domisili</label>
                                <p class="form-control-plaintext">{{ $club->alamat_domisili }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Alamat Latihan</label>
                                <p class="form-control-plaintext">{{ $club->alamat_latihan }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kepemilikan Lapangan</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-info">
                                        {{ ucfirst(str_replace('_', ' ', $club->kepemilikan_lapangan)) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Dasar Hukum</label>
                                <p class="form-control-plaintext">{{ $club->dasar_hukum ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Pelatih -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-person-workspace me-2"></i>Daftar Pelatih</h5>
                    </div>
                    <div class="card-body">
                        @if($club->pelatih->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Pelatih</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($club->pelatih as $index => $pelatih)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $pelatih->nama_pelatih }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $pelatih->status == 'aktif' ? 'success' : 'secondary' }}">
                                                        {{ ucfirst($pelatih->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-person-x fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Belum ada pelatih terdaftar</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Logo Club -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-image me-2"></i>Logo Club</h5>
                    </div>
                    <div class="card-body text-center">
                        @if($club->logo_path)
                            <img src="{{ Storage::url($club->logo_path) }}" alt="Logo {{ $club->nama_club }}" class="img-fluid rounded" style="max-height: 200px;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-image fs-1 text-muted"></i>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Statistik Peserta -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-people me-2"></i>Statistik Peserta</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Total Peserta</span>
                            <span class="badge bg-primary fs-6">{{ $stats['total_atlet'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Peserta Aktif</span>
                            <span class="badge bg-success fs-6">{{ $stats['atlet_aktif'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Total Pelatih</span>
                            <span class="badge bg-info fs-6">{{ $stats['total_pelatih'] }}</span>
                        </div>
                    </div>
                </div>

                <!-- Aksi -->
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="card-title mb-0"><i class="bi bi-gear me-2"></i>Aksi</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('club.edit', $club) }}" class="btn btn-warning">
                                <i class="bi bi-pencil me-2"></i>Edit Club
                            </a>
                            <a href="{{ route('club.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                            </a>
                            <form action="{{ route('club.destroy', $club) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus club ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="bi bi-trash me-2"></i>Hapus Club
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>