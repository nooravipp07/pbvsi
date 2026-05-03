<x-app-layout>
    <x-slot name="header">
        {{ __('Registrasi Club Baru') }}
    </x-slot>

    <div class="container-fluid">
        <form action="{{ route('club.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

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
                                    <input type="text" class="form-control @error('nama_club') is-invalid @enderror" id="nama_club" name="nama_club" value="{{ old('nama_club') }}" required>
                                    @error('nama_club') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="kode_club" class="form-label">Kode Club (3 Huruf) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kode_club') is-invalid @enderror" id="kode_club" name="kode_club" value="{{ old('kode_club') }}" maxlength="3" style="text-transform: uppercase;" required>
                                    @error('kode_club') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="nama_singkat" class="form-label">Nama Singkat (Opsional)</label>
                                    <input type="text" class="form-control @error('nama_singkat') is-invalid @enderror" id="nama_singkat" name="nama_singkat" value="{{ old('nama_singkat') }}">
                                    @error('nama_singkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="nama_ketua" class="form-label">Nama Ketua Club <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_ketua') is-invalid @enderror" id="nama_ketua" name="nama_ketua" value="{{ old('nama_ketua') }}" required>
                                    @error('nama_ketua') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="kecamatan" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kecamatan') is-invalid @enderror" id="kecamatan" name="kecamatan" value="{{ old('kecamatan') }}" required>
                                    @error('kecamatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="no_telp_club" class="form-label">No. Telepon Club</label>
                                    <input type="text" class="form-control @error('no_telp_club') is-invalid @enderror" id="no_telp_club" name="no_telp_club" value="{{ old('no_telp_club') }}">
                                    @error('no_telp_club') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="tgl_berdiri" class="form-label">Tanggal Berdiri</label>
                                    <input type="date" class="form-control @error('tgl_berdiri') is-invalid @enderror" id="tgl_berdiri" name="tgl_berdiri" value="{{ old('tgl_berdiri') }}">
                                    @error('tgl_berdiri') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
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
                                    <textarea class="form-control @error('alamat_domisili') is-invalid @enderror" id="alamat_domisili" name="alamat_domisili" rows="2" required>{{ old('alamat_domisili') }}</textarea>
                                    @error('alamat_domisili') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label for="dasar_hukum" class="form-label">Dasar Hukum (SK Kelurahan/Notaris)</label>
                                    <input type="text" class="form-control @error('dasar_hukum') is-invalid @enderror" id="dasar_hukum" name="dasar_hukum" value="{{ old('dasar_hukum') }}" placeholder="Contoh: SK Kelurahan No. .../...">
                                    @error('dasar_hukum') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label for="alamat_latihan" class="form-label">Alamat Tempat Latihan <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('alamat_latihan') is-invalid @enderror" id="alamat_latihan" name="alamat_latihan" rows="2" required>{{ old('alamat_latihan') }}</textarea>
                                    @error('alamat_latihan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label d-block">Kepemilikan Lapangan <span class="text-danger">*</span></label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('kepemilikan_lapangan') is-invalid @enderror" type="radio" name="kepemilikan_lapangan" id="sewa" value="sewa" {{ old('kepemilikan_lapangan') == 'sewa' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="sewa">Sewa</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('kepemilikan_lapangan') is-invalid @enderror" type="radio" name="kepemilikan_lapangan" id="milik_sendiri" value="milik_sendiri" {{ old('kepemilikan_lapangan') == 'milik_sendiri' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="milik_sendiri">Milik Sendiri</label>
                                    </div>
                                    @error('kepemilikan_lapangan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 3 — Data Pelatih -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="bi bi-person-badge me-2"></i>Bagian 3 — Data Pelatih</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                @for ($i = 0; $i < 5; $i++)
                                <div class="col-md-12">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">Pelatih {{ $i + 1 }}</span>
                                        <input type="text" class="form-control" name="pelatih[{{ $i }}][nama_pelatih]" value="{{ old('pelatih.' . $i . '.nama_pelatih') }}" placeholder="Masukkan Nama Pelatih {{ $i + 1 }}">
                                        <select class="form-select" name="pelatih[{{ $i }}][status]" style="max-width: 100px;">
                                            <option value="aktif" {{ old('pelatih.' . $i . '.status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="nonaktif" {{ old('pelatih.' . $i . '.status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                    </div>
                                </div>
                                @endfor
                                <div class="col-12">
                                    <small class="text-muted italic">* Kosongkan jika pelatih kurang dari 5 orang.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Bagian 4 — Logo Club -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="bi bi-image me-2"></i>Bagian 4 — Logo Club</h5>
                        </div>
                        <div class="card-body text-center" x-data="{ logoPreview: null }">
                            <div class="mb-3">
                                <template x-if="logoPreview">
                                    <img :src="logoPreview" class="img-thumbnail mb-3 shadow-sm" style="max-height: 200px; width: auto;">
                                </template>
                                <template x-if="!logoPreview">
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center mx-auto mb-3" style="height: 200px; width: 200px;">
                                        <i class="bi bi-image text-muted display-4"></i>
                                    </div>
                                </template>
                            </div>
                            <div class="mb-3 text-start">
                                <label for="logo" class="form-label">Pilih File Logo</label>
                                <input class="form-control @error('logo') is-invalid @enderror" type="file" id="logo" name="logo" accept="image/png, image/jpeg" 
                                    @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { logoPreview = e.target.result; }; reader.readAsDataURL(file); }">
                                <div class="form-text">Format: JPG/PNG, Max: 2MB</div>
                                @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="card shadow-sm">
                        <div class="card-body d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-2"></i>Simpan Data Club
                            </button>
                            <a href="{{ route('club.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        // Auto-uppercase for Kode Club
        document.getElementById('kode_club').addEventListener('input', function(e) {
            this.value = this.value.toUpperCase();
        });
    </script>
    @endpush
</x-app-layout>
