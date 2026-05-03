<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Anggota PBVSI Kab. Bandung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .verify-card { max-width: 500px; margin: 50px auto; border-radius: 20px; border: none; overflow: hidden; }
        .status-header { padding: 30px; text-align: center; color: white; }
        .status-valid { background: linear-gradient(135deg, #28a745 0%, #218838 100%); }
        .status-invalid { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); }
        .photo-frame { width: 92px; height: 122px; object-fit: cover; border-radius: 8px; border: 4px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.12); margin-top: -20px; background-color: #eee; }
        .info-wrap { margin-top: 28px; }
        .info-label { color: #6c757d; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; margin-bottom: 2px; }
        .info-value { font-weight: 700; color: #343a40; margin-bottom: 15px; font-size: 1.1rem; }
    </style>
</head>
<body>
    <div class="container px-4">
        @if(isset($error) && !isset($peserta))
            <div class="verify-card card shadow-lg">
                <div class="status-header status-invalid">
                    <i class="bi bi-x-circle-fill display-1 mb-3"></i>
                    <h2 class="fw-bold">VERIFIKASI GAGAL</h2>
                    <p class="mb-0">{{ $error }}</p>
                </div>
                <div class="card-body text-center py-5">
                    <p class="text-muted small">QR Code tidak dikenali oleh sistem PBVSI Kab. Bandung.</p>
                    <a href="/" class="btn btn-outline-danger px-4 rounded-pill btn-sm">Kembali ke Beranda</a>
                </div>
            </div>
        @else
            <div class="verify-card card shadow-lg">
                @php 
                    $isValid = isset($kta) && $kta->status_kta === 'valid' && $kta->tgl_berlaku >= now();
                @endphp
                
                <div class="status-header {{ $isValid ? 'status-valid' : 'status-invalid' }}">
                    <i class="bi {{ $isValid ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }} display-1 mb-3"></i>
                    <h2 class="fw-bold">
                        {{ $isValid ? 'ANGGOTA VALID' : 'TIDAK VALID' }}
                    </h2>
                    <p class="mb-0 opacity-75">
                        {{ $isValid ? 'Terverifikasi secara Sistem' : ($error ?? 'Masa Berlaku Habis / Dicabut') }}
                    </p>
                </div>
                
                <div class="card-body pt-0 text-center">
                    <img src="{{ asset('storage/' . $peserta->foto_path) }}" class="photo-frame mb-4" alt="Foto Atlet">
                    
                    <div class="row text-start px-4 info-wrap">
                        <div class="col-12 mb-3">
                            <div class="info-label">Nama Lengkap</div>
                            <div class="info-value mb-0">{{ strtoupper($peserta->nama_lengkap) }}</div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="info-label">Nama Club</div>
                            <div class="info-value mb-0 text-primary">{{ $peserta->club->nama_club }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">No. Registrasi</div>
                            <div class="info-value mb-0"><code>{{ $peserta->no_registrasi }}</code></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">NISN</div>
                            <div class="info-value mb-0">{{ $peserta->nisn ?: '-' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">No. KTA</div>
                            <div class="info-value mb-0">{{ $kta->no_kta ?? 'BELUM TERBIT' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Status Atlet</div>
                            <div class="info-value mb-0 text-{{ $peserta->status === 'aktif' ? 'success' : 'danger' }}">
                                {{ strtoupper($peserta->status) }}
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    <div class="text-center">
                        @php
                            $logoPath = $settings['logo_pengcab'] ?? null;
                            $logoAbs = $logoPath ? asset('storage/' . $logoPath) : null;
                        @endphp
                        @if($logoAbs)
                            <img src="{{ $logoAbs }}" height="40" class="mb-2 opacity-50" alt="Logo">
                        @endif
                        <p class="small text-muted mb-0 fw-bold">PENGPROV PBVSI JAWA BARAT</p>
                        <p class="small text-muted mb-0">PENGCAB PBVSI KABUPATEN BANDUNG</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
