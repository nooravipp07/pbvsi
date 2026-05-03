<x-app-layout>
    <x-slot name="header">
        {{ __('Registrasi Atlet / Peserta Didik Baru') }}
    </x-slot>

    <div class="container-fluid pb-5">
        <form action="{{ route('peserta.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <!-- Bagian Kiri: Data Identitas & Alamat -->
                <div class="col-lg-8">
                    <!-- Bagian 1 — Data Identitas -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="bi bi-person-badge me-2"></i>Bagian 1 — Data Identitas</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nik" class="form-label">NIK <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik" name="nik" value="{{ old('nik') }}" maxlength="16" required>
                                    <div class="form-text">16 digit NIK sesuai KTP/KK</div>
                                    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
                                    <div class="form-text">Nama sesuai akta lahir</div>
                                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select class="form-select @error('jenis_kelamin') is-invalid @enderror" id="jenis_kelamin" name="jenis_kelamin" required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="nisn" class="form-label">NISN</label>
                                    <input type="text" class="form-control @error('nisn') is-invalid @enderror" id="nisn" name="nisn" value="{{ old('nisn') }}" maxlength="10">
                                    <div class="form-text">10 digit Nomor Induk Siswa Nasional</div>
                                    @error('nisn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Kota/Kabupaten" required>
                                    @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="tgl_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tgl_lahir') is-invalid @enderror" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir') }}" required>
                                    @error('tgl_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="agama" class="form-label">Agama <span class="text-danger">*</span></label>
                                    <select class="form-select @error('agama') is-invalid @enderror" id="agama" name="agama" required>
                                        <option value="">Pilih Agama</option>
                                        @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu'] as $agama)
                                            <option value="{{ $agama }}" {{ old('agama') == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                                        @endforeach
                                    </select>
                                    @error('agama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 2 — Alamat Domisili -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="bi bi-geo-alt me-2"></i>Bagian 2 — Alamat Domisili</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="alamat_lengkap" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('alamat_lengkap') is-invalid @enderror" id="alamat_lengkap" name="alamat_lengkap" rows="2" required>{{ old('alamat_lengkap') }}</textarea>
                                    @error('alamat_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="rt_rw" class="form-label">RT/RW</label>
                                    <input type="text" class="form-control @error('rt_rw') is-invalid @enderror" id="rt_rw" name="rt_rw" value="{{ old('rt_rw') }}" placeholder="000/000">
                                    @error('rt_rw') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="desa_kelurahan" class="form-label">Desa/Kelurahan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('desa_kelurahan') is-invalid @enderror" id="desa_kelurahan" name="desa_kelurahan" value="{{ old('desa_kelurahan') }}" required>
                                    @error('desa_kelurahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="kecamatan" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kecamatan') is-invalid @enderror" id="kecamatan" name="kecamatan" value="{{ old('kecamatan') }}" required>
                                    @error('kecamatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="kabupaten_kota" class="form-label">Kabupaten/Kota <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kabupaten_kota') is-invalid @enderror" id="kabupaten_kota" name="kabupaten_kota" value="{{ old('kabupaten_kota', 'Bandung Barat') }}" required>
                                    @error('kabupaten_kota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="kode_pos" class="form-label">Kode Pos</label>
                                    <input type="text" class="form-control @error('kode_pos') is-invalid @enderror" id="kode_pos" name="kode_pos" value="{{ old('kode_pos') }}">
                                    @error('kode_pos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="no_telp" class="form-label">No. HP/WA <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('no_telp') is-invalid @enderror" id="no_telp" name="no_telp" value="{{ old('no_telp') }}" required>
                                    @error('no_telp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label for="email" class="form-label">Email (Opsional)</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bagian Kanan: Ortu, Keolahragaan, Foto -->
                <div class="col-lg-4">
                    <!-- Bagian 3 — Data Orang Tua/Wali -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="bi bi-people me-2"></i>Bagian 3 — Data Orang Tua</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="nama_orang_tua" class="form-label">Nama Orang Tua/Wali <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_orang_tua') is-invalid @enderror" id="nama_orang_tua" name="nama_orang_tua" value="{{ old('nama_orang_tua') }}" required>
                                    @error('nama_orang_tua') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label for="no_telp_ortu" class="form-label">No. HP Orang Tua <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('no_telp_ortu') is-invalid @enderror" id="no_telp_ortu" name="no_telp_ortu" value="{{ old('no_telp_ortu') }}" required>
                                    @error('no_telp_ortu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 4 — Data Keolahragaan -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="bi bi-trophy me-2"></i>Bagian 4 — Data Keolahragaan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="id_club" class="form-label">Club <span class="text-danger">*</span></label>
                                    @if(Auth::user()->role === 'admin_club')
                                    @php $adminClub = $clubs->first(); @endphp
                                    <input type="hidden" name="id_club" value="{{ old('id_club', $adminClub?->id) }}">
                                    <input type="text" class="form-control" value="{{ $adminClub?->nama_club }} ({{ $adminClub?->kode_club }})" readonly>
                                    <div class="form-text">Admin Club hanya dapat mendaftarkan peserta ke club miliknya.</div>
                                    @else
                                    <select class="form-select @error('id_club') is-invalid @enderror" id="id_club" name="id_club" required>
                                        <option value="">Pilih Club</option>
                                        @foreach($clubs as $club)
                                            <option value="{{ $club->id }}" {{ old('id_club') == $club->id ? 'selected' : '' }}>{{ $club->nama_club }} ({{ $club->kode_club }})</option>
                                        @endforeach
                                    </select>
                                    @endif
                                    @error('id_club') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label for="posisi_bermain" class="form-label">Posisi Bermain</label>
                                    <select class="form-select @error('posisi_bermain') is-invalid @enderror" id="posisi_bermain" name="posisi_bermain">
                                        <option value="">Pilih Posisi</option>
                                        @foreach(['Setter', 'Libero', 'Outside Spiker', 'Middle Blocker', 'Opposite'] as $posisi)
                                            <option value="{{ $posisi }}" {{ old('posisi_bermain') == $posisi ? 'selected' : '' }}>{{ $posisi }}</option>
                                        @endforeach
                                    </select>
                                    @error('posisi_bermain') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-6">
                                    <label for="tinggi_badan" class="form-label">Tinggi (cm)</label>
                                    <input type="number" class="form-control @error('tinggi_badan') is-invalid @enderror" id="tinggi_badan" name="tinggi_badan" value="{{ old('tinggi_badan') }}">
                                    @error('tinggi_badan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-6">
                                    <label for="berat_badan" class="form-label">Berat (kg)</label>
                                    <input type="number" class="form-control @error('berat_badan') is-invalid @enderror" id="berat_badan" name="berat_badan" value="{{ old('berat_badan') }}">
                                    @error('berat_badan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label for="tgl_berlaku_sd" class="form-label">Masa Berlaku KTA s/d <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tgl_berlaku_sd') is-invalid @enderror" id="tgl_berlaku_sd" name="tgl_berlaku_sd" value="{{ old('tgl_berlaku_sd', date('Y-12-31', strtotime('+1 year'))) }}" required>
                                    @error('tgl_berlaku_sd') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 5 — Foto Peserta -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="bi bi-camera me-2"></i>Bagian 5 — Foto Peserta</h5>
                        </div>
                        <div class="card-body text-center" x-data="{ photoPreview: null }">
                            <div class="mb-3">
                                <template x-if="photoPreview">
                                    <div class="position-relative d-inline-block">
                                        <img :src="photoPreview" class="img-thumbnail shadow-sm" style="width: 150px; height: 200px; object-fit: cover; border: 3px solid #dc3545;">
                                        <div class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">Preview 3x4</div>
                                    </div>
                                </template>
                                <template x-if="!photoPreview">
                                    <div class="bg-light border rounded d-flex flex-column align-items-center justify-content-center mx-auto mb-3" style="width: 150px; height: 200px; border: 2px dashed #ccc !important;">
                                        <i class="bi bi-person-bounding-box text-muted display-4"></i>
                                        <span class="small text-muted">Foto 3x4</span>
                                    </div>
                                </template>
                            </div>
                            <div class="mb-3 text-start">
                                <label for="foto" class="form-label">Pilih Foto <span class="text-danger">*</span></label>
                                <input class="form-control @error('foto') is-invalid @enderror" type="file" id="foto" name="foto" accept="image/png, image/jpeg" required
                                    @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL(file); }">
                                <div class="form-text small mt-2">
                                    <ul class="ps-3 mb-0">
                                        <li>Format: JPG/PNG, Max: 2MB</li>
                                        <li>Background: Merah</li>
                                        <li>Ukuran: Proporsi 3x4</li>
                                    </ul>
                                </div>
                                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="card shadow-sm border-0 bg-transparent">
                        <div class="card-body p-0 d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold">
                                <i class="bi bi-person-plus-fill me-2"></i>Daftarkan Atlet
                            </button>
                            <a href="{{ route('peserta.index') }}" class="btn btn-light border py-2">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
