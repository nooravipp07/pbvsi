<x-app-layout>
    <x-slot name="header">
        {{ __('Ajukan Mutasi Atlet') }}
    </x-slot>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-primary">Formulir Pengajuan Mutasi</h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning d-flex align-items-center small mb-4">
                            <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                            <div>
                                Pengajuan ini memerlukan persetujuan dari <strong>Admin Pengcab PBVSI KBB</strong> sebelum perubahan data berlaku.
                            </div>
                        </div>

                        <form action="{{ route('mutasi.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id_peserta" value="{{ $peserta->id }}">

                            <div class="row mb-4">
                                <div class="col-md-4 text-center">
                                    <img src="{{ $peserta->foto_path ? asset('storage/' . $peserta->foto_path) : 'https://ui-avatars.com/api/?name=' . urlencode($peserta->nama_lengkap) }}" 
                                         class="img-thumbnail rounded mb-2" style="width: 120px; height: 150px; object-fit: cover;">
                                </div>
                                <div class="col-md-8">
                                    <table class="table table-sm table-borderless small mb-0">
                                        <tr>
                                            <th width="35%">Nama Atlet</th>
                                            <td>: {{ $peserta->nama_lengkap }}</td>
                                        </tr>
                                        <tr>
                                            <th>No. Registrasi</th>
                                            <td>: <code>{{ $peserta->no_registrasi }}</code></td>
                                        </tr>
                                        <tr>
                                            <th>Club Saat Ini</th>
                                            <td>: {{ $peserta->club->nama_club }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Jenis Mutasi</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_mutasi" id="pindah" value="pindah" checked x-on:change="showTujuan = true">
                                        <label class="form-check-label" for="pindah">Pindah Club</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_mutasi" id="keluar" value="keluar" x-on:change="showTujuan = false">
                                        <label class="form-check-label" for="keluar">Keluar</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_mutasi" id="pinjam" value="pinjam" x-on:change="showTujuan = true">
                                        <label class="form-check-label" for="pinjam">Peminjaman</label>
                                    </div>
                                </div>
                            </div>

                            <div id="divTujuan" class="mb-3" x-show="showTujuan">
                                <label class="form-label fw-bold">Club Tujuan</label>
                                <select name="id_club_tujuan" class="form-select @error('id_club_tujuan') is-invalid @enderror">
                                    <option value="">-- Pilih Club Tujuan --</option>
                                    @foreach($clubs as $club)
                                        <option value="{{ $club->id }}">{{ $club->nama_club }} ({{ $club->kecamatan }})</option>
                                    @endforeach
                                </select>
                                @error('id_club_tujuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Tanggal Efektif</label>
                                <input type="date" name="tgl_mutasi" class="form-control @error('tgl_mutasi') is-invalid @enderror" value="{{ date('Y-m-d') }}">
                                @error('tgl_mutasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Keterangan / Alasan</label>
                                <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3" placeholder="Contoh: Pindah domisili, Habis masa kontrak, dll..."></textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('mutasi.index') }}" class="btn btn-light border">Batal</a>
                                <button type="submit" class="btn btn-primary px-5">Ajukan Sekarang</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Simple Alpine.js like behavior if Alpine is not fully loaded in this view
        const radioPindah = document.getElementById('pindah');
        const radioKeluar = document.getElementById('keluar');
        const radioPinjam = document.getElementById('pinjam');
        const divTujuan = document.getElementById('divTujuan');

        function updateTujuanVisibility() {
            if (radioKeluar.checked) {
                divTujuan.style.display = 'none';
            } else {
                divTujuan.style.display = 'block';
            }
        }

        radioPindah.addEventListener('change', updateTujuanVisibility);
        radioKeluar.addEventListener('change', updateTujuanVisibility);
        radioPinjam.addEventListener('change', updateTujuanVisibility);
        
        updateTujuanVisibility();
    </script>
    @endpush
</x-app-layout>
