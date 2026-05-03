<x-app-layout>
    <x-slot name="header">
        {{ __('Edit Atlet / Peserta Didik') }}
    </x-slot>

    <div class="container-fluid pb-5">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark d-flex align-items-center justify-content-between">
                <div class="fw-bold"><i class="bi bi-pencil-square me-2"></i>Form Edit Peserta</div>
                <div class="small text-muted">
                    No. Registrasi: <code class="fw-bold">{{ $pesertum->no_registrasi }}</code>
                </div>
            </div>

            <div class="card-body">
                <form action="{{ route('peserta.update', $pesertum) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">NIK <span class="text-danger">*</span></label>
                                    <input type="text" name="nik" maxlength="16" required
                                        class="form-control @error('nik') is-invalid @enderror"
                                        value="{{ old('nik', $pesertum->nik) }}">
                                    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">NISN</label>
                                    <input type="text" name="nisn" maxlength="10"
                                        class="form-control @error('nisn') is-invalid @enderror"
                                        value="{{ old('nisn', $pesertum->nisn) }}">
                                    @error('nisn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_lengkap" required
                                        class="form-control @error('nama_lengkap') is-invalid @enderror"
                                        value="{{ old('nama_lengkap', $pesertum->nama_lengkap) }}">
                                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="jenis_kelamin" required class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                        <option value="">Pilih</option>
                                        <option value="L" {{ old('jenis_kelamin', $pesertum->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $pesertum->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" name="tempat_lahir" required
                                        class="form-control @error('tempat_lahir') is-invalid @enderror"
                                        value="{{ old('tempat_lahir', $pesertum->tempat_lahir) }}">
                                    @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" name="tgl_lahir" required
                                        class="form-control @error('tgl_lahir') is-invalid @enderror"
                                        value="{{ old('tgl_lahir', optional($pesertum->tgl_lahir)->format('Y-m-d')) }}">
                                    @error('tgl_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Agama <span class="text-danger">*</span></label>
                                    <select name="agama" required class="form-select @error('agama') is-invalid @enderror">
                                        <option value="">Pilih</option>
                                        @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu'] as $agama)
                                            <option value="{{ $agama }}" {{ old('agama', $pesertum->agama) === $agama ? 'selected' : '' }}>{{ $agama }}</option>
                                        @endforeach
                                    </select>
                                    @error('agama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. HP/WA <span class="text-danger">*</span></label>
                                    <input type="text" name="no_telp" required
                                        class="form-control @error('no_telp') is-invalid @enderror"
                                        value="{{ old('no_telp', $pesertum->no_telp) }}">
                                    @error('no_telp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea name="alamat_lengkap" rows="2" required
                                        class="form-control @error('alamat_lengkap') is-invalid @enderror">{{ old('alamat_lengkap', $pesertum->alamat_lengkap) }}</textarea>
                                    @error('alamat_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">RT/RW</label>
                                    <input type="text" name="rt_rw"
                                        class="form-control @error('rt_rw') is-invalid @enderror"
                                        value="{{ old('rt_rw', $pesertum->rt_rw) }}">
                                    @error('rt_rw') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Desa/Kelurahan <span class="text-danger">*</span></label>
                                    <input type="text" name="desa_kelurahan" required
                                        class="form-control @error('desa_kelurahan') is-invalid @enderror"
                                        value="{{ old('desa_kelurahan', $pesertum->desa_kelurahan) }}">
                                    @error('desa_kelurahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                    <input type="text" name="kecamatan" required
                                        class="form-control @error('kecamatan') is-invalid @enderror"
                                        value="{{ old('kecamatan', $pesertum->kecamatan) }}">
                                    @error('kecamatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Kabupaten/Kota <span class="text-danger">*</span></label>
                                    <input type="text" name="kabupaten_kota" required
                                        class="form-control @error('kabupaten_kota') is-invalid @enderror"
                                        value="{{ old('kabupaten_kota', $pesertum->kabupaten_kota) }}">
                                    @error('kabupaten_kota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Kode Pos</label>
                                    <input type="text" name="kode_pos"
                                        class="form-control @error('kode_pos') is-invalid @enderror"
                                        value="{{ old('kode_pos', $pesertum->kode_pos) }}">
                                    @error('kode_pos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $pesertum->email) }}">
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Orang Tua/Wali <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_orang_tua" required
                                        class="form-control @error('nama_orang_tua') is-invalid @enderror"
                                        value="{{ old('nama_orang_tua', $pesertum->nama_orang_tua) }}">
                                    @error('nama_orang_tua') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. HP Orang Tua <span class="text-danger">*</span></label>
                                    <input type="text" name="no_telp_ortu" required
                                        class="form-control @error('no_telp_ortu') is-invalid @enderror"
                                        value="{{ old('no_telp_ortu', $pesertum->no_telp_ortu) }}">
                                    @error('no_telp_ortu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Club <span class="text-danger">*</span></label>
                                    @if(Auth::user()->role === 'admin_club')
                                    @php $adminClub = $clubs->first(); @endphp
                                    <input type="hidden" name="id_club" value="{{ old('id_club', $adminClub?->id ?? $pesertum->id_club) }}">
                                    <input type="text" class="form-control" value="{{ $adminClub?->nama_club ?? $pesertum->club?->nama_club }} ({{ $adminClub?->kode_club ?? $pesertum->club?->kode_club }})" readonly>
                                    <div class="form-text">Admin Club tidak dapat mengganti club peserta secara langsung.</div>
                                    @else
                                    <select name="id_club" required class="form-select @error('id_club') is-invalid @enderror">
                                        <option value="">Pilih Club</option>
                                        @foreach($clubs as $club)
                                            <option value="{{ $club->id }}" {{ old('id_club', $pesertum->id_club) == $club->id ? 'selected' : '' }}>
                                                {{ $club->nama_club }} ({{ $club->kode_club }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @endif
                                    @error('id_club') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    @if(Auth::user()->role !== 'admin_club')
                                    <div class="form-text text-danger">
                                        Jika club diubah, peserta akan dimutasi: status kembali <strong>pending</strong>,
                                        seluruh riwayat KTA lama dihapus, dan wajib verifikasi serta penerbitan KTA ulang.
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Posisi Bermain</label>
                                    <select name="posisi_bermain" class="form-select @error('posisi_bermain') is-invalid @enderror">
                                        <option value="">Pilih Posisi</option>
                                        @foreach(['Setter', 'Libero', 'Outside Spiker', 'Middle Blocker', 'Opposite'] as $posisi)
                                            <option value="{{ $posisi }}" {{ old('posisi_bermain', $pesertum->posisi_bermain) === $posisi ? 'selected' : '' }}>
                                                {{ $posisi }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('posisi_bermain') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tinggi (cm)</label>
                                    <input type="number" name="tinggi_badan" class="form-control @error('tinggi_badan') is-invalid @enderror"
                                        value="{{ old('tinggi_badan', $pesertum->tinggi_badan) }}">
                                    @error('tinggi_badan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Berat (kg)</label>
                                    <input type="number" name="berat_badan" class="form-control @error('berat_badan') is-invalid @enderror"
                                        value="{{ old('berat_badan', $pesertum->berat_badan) }}">
                                    @error('berat_badan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Masa Berlaku KTA s/d <span class="text-danger">*</span></label>
                                    <input type="date" name="tgl_berlaku_sd" required class="form-control @error('tgl_berlaku_sd') is-invalid @enderror"
                                        value="{{ old('tgl_berlaku_sd', optional($pesertum->tgl_berlaku_sd)->format('Y-m-d')) }}">
                                    @error('tgl_berlaku_sd') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card shadow-sm">
                                <div class="card-header bg-light">
                                    <div class="fw-bold"><i class="bi bi-camera me-2"></i>Foto Peserta</div>
                                </div>
                                <div class="card-body text-center" x-data="{ photoPreview: null }">
                                    <div class="mb-3">
                                        <template x-if="photoPreview">
                                            <img :src="photoPreview" class="img-thumbnail shadow-sm" style="width: 150px; height: 200px; object-fit: cover;">
                                        </template>
                                        <template x-if="!photoPreview">
                                            <div>
                                                @if($pesertum->foto_path)
                                                    <img src="{{ Storage::url($pesertum->foto_path) }}" class="img-thumbnail shadow-sm" style="width: 150px; height: 200px; object-fit: cover;" alt="Foto">
                                                    <div class="small text-muted mt-2">Foto saat ini</div>
                                                @else
                                                    <div class="bg-light border rounded d-flex flex-column align-items-center justify-content-center mx-auto" style="width: 150px; height: 200px; border: 2px dashed #ccc !important;">
                                                        <i class="bi bi-person-bounding-box text-muted display-6"></i>
                                                        <span class="small text-muted">Belum ada foto</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </template>
                                    </div>

                                    <div class="text-start">
                                        <label class="form-label">Ganti Foto (opsional)</label>
                                        <input class="form-control @error('foto') is-invalid @enderror" type="file" name="foto" accept="image/png, image/jpeg"
                                            @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL(file); }">
                                        <div class="form-text">Biarkan kosong jika tidak ingin mengganti foto.</div>
                                        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-3">
                                <button type="submit" class="btn btn-warning fw-bold py-2">
                                    <i class="bi bi-save me-2"></i>Simpan Perubahan
                                </button>
                                <a href="{{ route('peserta.show', $pesertum) }}" class="btn btn-light border py-2">
                                    <i class="bi bi-arrow-left me-2"></i>Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

