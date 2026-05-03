<x-app-layout>
    <x-slot name="header">
        {{ __('Pengaturan KTA') }}
    </x-slot>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-gear me-2"></i>Konfigurasi Item KTA</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('setting.kta.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <h6 class="fw-bold border-bottom pb-2">Identitas Pejabat</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Ketua Pengcab</label>
                                        <input type="text" name="nama_ketua" class="form-control" value="{{ $settings['nama_ketua'] ?? '' }}" placeholder="Contoh: Nama Ketua, S.Pd.">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Jabatan</label>
                                        <input type="text" name="jabatan_ketua" class="form-control" value="{{ $settings['jabatan_ketua'] ?? '' }}" placeholder="Contoh: Ketua Pengcab PBVSI Kab. Bandung">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h6 class="fw-bold border-bottom pb-2">Aset Digital (Gambar)</h6>
                                <div class="row g-4">
                                    <div class="col-md-4 text-center">
                                        <label class="form-label d-block">Cap Pengcab</label>
                                        @if(isset($settings['cap_pengcab']))
                                            <img src="{{ Storage::url($settings['cap_pengcab']) }}" class="img-thumbnail mb-2" style="height: 100px;">
                                        @else
                                            <div class="bg-light border rounded mb-2 d-flex align-items-center justify-content-center" style="height: 100px;">
                                                <i class="bi bi-patch-check text-muted"></i>
                                            </div>
                                        @endif
                                        <input type="file" name="cap_pengcab" class="form-control form-control-sm" accept="image/*">
                                        <small class="text-muted">PNG Transparan direkomendasikan</small>
                                    </div>

                                    <div class="col-md-4 text-center">
                                        <label class="form-label d-block">TTD Ketua</label>
                                        @if(isset($settings['ttd_ketua']))
                                            <img src="{{ Storage::url($settings['ttd_ketua']) }}" class="img-thumbnail mb-2" style="height: 100px;">
                                        @else
                                            <div class="bg-light border rounded mb-2 d-flex align-items-center justify-content-center" style="height: 100px;">
                                                <i class="bi bi-pen text-muted"></i>
                                            </div>
                                        @endif
                                        <input type="file" name="ttd_ketua" class="form-control form-control-sm" accept="image/*">
                                        <small class="text-muted">PNG Transparan direkomendasikan</small>
                                    </div>

                                    <div class="col-md-4 text-center">
                                        <label class="form-label d-block">Logo Pengcab</label>
                                        @if(isset($settings['logo_pengcab']))
                                            <img src="{{ Storage::url($settings['logo_pengcab']) }}" class="img-thumbnail mb-2" style="height: 100px;">
                                        @else
                                            <div class="bg-light border rounded mb-2 d-flex align-items-center justify-content-center" style="height: 100px;">
                                                <i class="bi bi-shield-check text-muted"></i>
                                            </div>
                                        @endif
                                        <input type="file" name="logo_pengcab" class="form-control form-control-sm" accept="image/*">
                                        <small class="text-muted">PNG Transparan direkomendasikan</small>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end border-top pt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Simpan Pengaturan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-info-circle me-2"></i>Informasi</h5>
                    </div>
                    <div class="card-body">
                        <p class="small text-muted">
                            Pengaturan di sini akan langsung berdampak pada tampilan KTA yang dicetak (PDF). Pastikan gambar yang diunggah memiliki kualitas yang baik dan latar belakang transparan (PNG) untuk hasil terbaik.
                        </p>
                        <ul class="small text-muted ps-3">
                            <li>Ukuran Cap: Kotak (1:1)</li>
                            <li>Ukuran TTD: Persegi Panjang</li>
                            <li>Format: JPG/PNG/GIF (Cap/TTD/Logo Max 1MB)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
