<x-app-layout>
    <x-slot name="header">
        {{ __('Edit Club: ' . $club->nama_club) }}
    </x-slot>

    <div class="container-fluid">
        <form action="{{ route('club.update', $club) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-lg-8">
                    <!-- Bagian 1 — Identitas Club -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="bi bi-info-circle me-2"></i>Bagian 1 — Identitas Club</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label for="nama_club" class="form-label">Nama Club <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_club') is-invalid @enderror" id="nama_club" name="nama_club" value="{{ old('nama_club', $club->nama_club) }}" required>
                                    @error('nama_club') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="kode_club" class="form-label">Kode Club (3 Huruf) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kode_club') is-invalid @enderror" id="kode_club" name="kode_club" value="{{ old('kode_club', $club->kode_club) }}" maxlength="3" style="text-transform: uppercase;" required>
                                    @error('kode_club') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="nama_singkat" class="form-label">Nama Singkat (Opsional)</label>
                                    <input type="text" class="form-control @error('nama_singkat') is-invalid @enderror" id="nama_singkat" name="nama_singkat" value="{{ old('nama_singkat', $club->nama_singkat) }}">
                                    @error('nama_singkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="nama_ketua" class="form-label">Nama Ketua Club <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_ketua') is-invalid @enderror" id="nama_ketua" name="nama_ketua" value="{{ old('nama_ketua', $club->nama_ketua) }}" required>
                                    @error('nama_ketua') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="kecamatan" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kecamatan') is-invalid @enderror" id="kecamatan" name="kecamatan" value="{{ old('kecamatan', $club->kecamatan) }}" required>
                                    @error('kecamatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="no_telp_club" class="form-label">No. Telepon Club</label>
                                    <input type="text" class="form-control @error('no_telp_club') is-invalid @enderror" id="no_telp_club" name="no_telp_club" value="{{ old('no_telp_club', $club->no_telp_club) }}">
                                    @error('no_telp_club') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="tgl_berdiri" class="form-label">Tanggal Berdiri</label>
                                    <input type="date" class="form-control @error('tgl_berdiri') is-invalid @enderror" id="tgl_berdiri" name="tgl_berdiri" value="{{ old('tgl_berdiri', $club->tgl_berdiri) }}">
                                    @error('tgl_berdiri') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                        <option value="aktif" {{ old('status', $club->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="nonaktif" {{ old('status', $club->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 2 — Lokasi & Legalitas -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="bi bi-geo-alt me-2"></i>Bagian 2 — Lokasi & Legalitas</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="alamat_domisili" class="form-label">Alamat Domisili Club <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('alamat_domisili') is-invalid @enderror" id="alamat_domisili" name="alamat_domisili" rows="2" required>{{ old('alamat_domisili', $club->alamat_domisili) }}</textarea>
                                    @error('alamat_domisili') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label for="dasar_hukum" class="form-label">Dasar Hukum (SK Kelurahan/Notaris)</label>
                                    <input type="text" class="form-control @error('dasar_hukum') is-invalid @enderror" id="dasar_hukum" name="dasar_hukum" value="{{ old('dasar_hukum', $club->dasar_hukum) }}" placeholder="Contoh: SK Kelurahan No. .../...">
                                    @error('dasar_hukum') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label for="alamat_latihan" class="form-label">Alamat Tempat Latihan <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('alamat_latihan') is-invalid @enderror" id="alamat_latihan" name="alamat_latihan" rows="2" required>{{ old('alamat_latihan', $club->alamat_latihan) }}</textarea>
                                    @error('alamat_latihan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label d-block">Kepemilikan Lapangan <span class="text-danger">*</span></label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('kepemilikan_lapangan') is-invalid @enderror" type="radio" name="kepemilikan_lapangan" id="sewa" value="sewa" {{ old('kepemilikan_lapangan', $club->kepemilikan_lapangan) == 'sewa' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="sewa">Sewa</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('kepemilikan_lapangan') is-invalid @enderror" type="radio" name="kepemilikan_lapangan" id="milik_sendiri" value="milik_sendiri" {{ old('kepemilikan_lapangan', $club->kepemilikan_lapangan) == 'milik_sendiri' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="milik_sendiri">Milik Sendiri</label>
                                    </div>
                                    @error('kepemilikan_lapangan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>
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
                                <img src="{{ Storage::url($club->logo_path) }}" alt="Logo {{ $club->nama_club }}" class="img-fluid rounded mb-3" style="max-height: 150px;">
                            @endif
                            <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, GIF. Max: 2MB</div>
                            @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- Daftar Pelatih -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0"><i class="bi bi-person-workspace me-2"></i>Daftar Pelatih</h5>
                        </div>
                        <div class="card-body">
                            <div id="pelatih-container">
                                @foreach($club->pelatih as $index => $pelatih)
                                    <div class="mb-3 pelatih-item">
                                        <div class="input-group">
                                            <span class="input-group-text">{{ $index + 1 }}</span>
                                            <input type="text" class="form-control" name="pelatih[{{ $index }}][nama_pelatih]" value="{{ old('pelatih.' . $index . '.nama_pelatih', $pelatih->nama_pelatih) }}" placeholder="Nama Pelatih">
                                            <select class="form-select" name="pelatih[{{ $index }}][status]" style="max-width: 100px;">
                                                <option value="aktif" {{ old('pelatih.' . $index . '.status', $pelatih->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="nonaktif" {{ old('pelatih.' . $index . '.status', $pelatih->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="add-pelatih">
                                <i class="bi bi-plus me-2"></i>Tambah Pelatih
                            </button>
                        </div>
                    </div>

                    <!-- Aksi -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="card-title mb-0"><i class="bi bi-gear me-2"></i>Aksi</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Update Club
                                </button>
                                <a href="{{ route('club.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        let pelatihCount = {{ $club->pelatih->count() }};
        
        document.getElementById('add-pelatih').addEventListener('click', function() {
            pelatihCount++;
            const container = document.getElementById('pelatih-container');
            const pelatihItem = document.createElement('div');
            pelatihItem.className = 'mb-3 pelatih-item';
            pelatihItem.innerHTML = `
                <div class="input-group">
                    <span class="input-group-text">${pelatihCount}</span>
                    <input type="text" class="form-control" name="pelatih[${pelatihCount - 1}][nama_pelatih]" placeholder="Nama Pelatih">
                    <select class="form-select" name="pelatih[${pelatihCount - 1}][status]" style="max-width: 100px;">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                    <button type="button" class="btn btn-outline-danger" onclick="this.closest('.pelatih-item').remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
            container.appendChild(pelatihItem);
        });
    </script>
    @endpush
</x-app-layout>