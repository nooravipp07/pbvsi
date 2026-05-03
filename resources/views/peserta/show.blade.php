<x-app-layout>
    <x-slot name="header">
        {{ __('Detail Peserta: ' . $pesertum->nama_lengkap) }}
    </x-slot>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <!-- Informasi Identitas -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-person-badge me-2"></i>Informasi Identitas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">No. Registrasi</label>
                                <p class="form-control-plaintext text-primary fw-bold">{{ $pesertum->no_registrasi }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">NISN</label>
                                <p class="form-control-plaintext">{{ $pesertum->nisn ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">NIK</label>
                                <p class="form-control-plaintext">{{ substr($pesertum->nik, 0, 6) . '****' . substr($pesertum->nik, -4) }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <p class="form-control-plaintext">{{ $pesertum->nama_lengkap }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                <p class="form-control-plaintext">{{ $pesertum->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Agama</label>
                                <p class="form-control-plaintext">{{ ucfirst($pesertum->agama) }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tempat Lahir</label>
                                <p class="form-control-plaintext">{{ $pesertum->tempat_lahir }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal Lahir</label>
                                <p class="form-control-plaintext">{{ \Carbon\Carbon::parse($pesertum->tgl_lahir)->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tinggi Badan</label>
                                <p class="form-control-plaintext">{{ $pesertum->tinggi_badan ? $pesertum->tinggi_badan . ' cm' : '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Berat Badan</label>
                                <p class="form-control-plaintext">{{ $pesertum->berat_badan ? $pesertum->berat_badan . ' kg' : '-' }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Posisi Bermain</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-primary">{{ $pesertum->posisi_bermain ?? '-' }}</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Status</label>
                                <p class="form-control-plaintext">
                                    @if($pesertum->status == 'aktif')
                                        <span class="badge bg-success">AKTIF</span>
                                    @elseif($pesertum->status == 'pending')
                                        <span class="badge bg-warning">PENDING</span>
                                    @elseif($pesertum->status == 'keluar')
                                        <span class="badge bg-danger">KELUAR</span>
                                    @elseif($pesertum->status == 'pindah')
                                        <span class="badge bg-info text-dark">PINDAH</span>
                                    @elseif($pesertum->status == 'pinjam')
                                        <span class="badge bg-warning text-dark">PINJAM</span>
                                    @else
                                        <span class="badge bg-secondary">NONAKTIF</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Alamat -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-geo-alt me-2"></i>Informasi Alamat</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Alamat Lengkap</label>
                                <p class="form-control-plaintext">{{ $pesertum->alamat_lengkap }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">RT/RW</label>
                                <p class="form-control-plaintext">{{ $pesertum->rt_rw ?? '-' }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Desa/Kelurahan</label>
                                <p class="form-control-plaintext">{{ $pesertum->desa_kelurahan }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Kecamatan</label>
                                <p class="form-control-plaintext">{{ $pesertum->kecamatan }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kabupaten/Kota</label>
                                <p class="form-control-plaintext">{{ $pesertum->kabupaten_kota }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kode Pos</label>
                                <p class="form-control-plaintext">{{ $pesertum->kode_pos ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Orang Tua -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-people me-2"></i>Informasi Orang Tua</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Orang Tua</label>
                                <p class="form-control-plaintext">{{ $pesertum->nama_orang_tua ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">No. Telp Orang Tua</label>
                                <p class="form-control-plaintext">{{ $pesertum->no_telp_ortu ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Kontak -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-telephone me-2"></i>Informasi Kontak</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">No. Telepon</label>
                                <p class="form-control-plaintext">{{ $pesertum->no_telp ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email</label>
                                <p class="form-control-plaintext">{{ $pesertum->email ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Foto Peserta -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="card-title mb-0"><i class="bi bi-image me-2"></i>Foto Peserta</h5>
                    </div>
                    <div class="card-body text-center">
                        @if($pesertum->foto_path)
                            <img src="{{ Storage::url($pesertum->foto_path) }}" alt="Foto {{ $pesertum->nama_lengkap }}" class="img-fluid rounded" style="max-height: 300px;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 300px;">
                                <i class="bi bi-person fs-1 text-muted"></i>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Informasi Club -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-building me-2"></i>Informasi Club</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Club</label>
                            <p class="form-control-plaintext">{{ $pesertum->club->nama_club }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kode Club</label>
                            <p class="form-control-plaintext">{{ $pesertum->club->kode_club }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Ketua Club</label>
                            <p class="form-control-plaintext">{{ $pesertum->club->nama_ketua }}</p>
                        </div>
                    </div>
                </div>

                <!-- Riwayat KTA -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-card-text me-2"></i>Riwayat KTA</h5>
                    </div>
                    <div class="card-body">
                        @if($ktaLogs->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No. KTA</th>
                                            <th>Tgl Terbit</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($ktaLogs as $kta)
                                            <tr>
                                                <td>{{ $kta->no_kta }}</td>
                                                <td>{{ \Carbon\Carbon::parse($kta->tgl_terbit)->format('d/m/Y') }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $kta->status_kta == 'valid' ? 'success' : ($kta->status_kta == 'kadaluarsa' ? 'warning' : 'danger') }}">
                                                        {{ ucfirst($kta->status_kta) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-3">
                                <i class="bi bi-card-text fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Belum ada KTA yang diterbitkan</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Aksi -->
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="card-title mb-0"><i class="bi bi-gear me-2"></i>Aksi</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if(!in_array($pesertum->status, ['keluar', 'pindah']))
                                <a href="{{ route('peserta.edit', $pesertum) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil me-2"></i>Edit Peserta
                                </a>
                                <form action="{{ route('peserta.destroy', $pesertum) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peserta ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100">
                                        <i class="bi bi-trash me-2"></i>Hapus Peserta
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('peserta.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>