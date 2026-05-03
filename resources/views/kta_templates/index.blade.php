<x-app-layout>
    <x-slot name="header">
        {{ __('Template KTA (Dinamis)') }}
    </x-slot>

    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <div class="fw-bold"><i class="bi bi-plus-circle me-2"></i>Buat Template Baru</div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('kta-templates.store') }}">
                            @csrf
                            <label class="form-label">Nama Template</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Template 2026" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <button class="btn btn-primary w-100 mt-3">
                                <i class="bi bi-magic me-2"></i>Buat & Atur Layout
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-info text-white">
                        <div class="fw-bold"><i class="bi bi-info-circle me-2"></i>Cara Pakai</div>
                    </div>
                    <div class="card-body small text-muted">
                        <ol class="ps-3 mb-0">
                            <li>Buat template baru.</li>
                            <li>Masuk Builder, upload background depan/belakang.</li>
                            <li>Tambahkan elemen (teks/logo/foto/QR) dan geser sesuka hati.</li>
                            <li>Set salah satu template jadi <b>Aktif</b>.</li>
                            <li>Generate KTA akan mengikuti template aktif.</li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex align-items-center justify-content-between">
                        <div class="fw-bold"><i class="bi bi-layers me-2"></i>Daftar Template</div>
                        @if($active->count())
                            <span class="badge bg-success">Aktif: {{ $active->count() }} template</span>
                        @else
                            <span class="badge bg-secondary">Belum ada template aktif</span>
                        @endif
                    </div>
                    <div class="card-body">
                        @if($templates->count() === 0)
                            <div class="text-center py-5 text-muted">
                                Belum ada template. Buat template baru di panel kiri.
                            </div>
                        @else
                            <div class="row g-3">
                                @foreach($templates as $tpl)
                                    <div class="col-md-6">
                                        <div class="border rounded p-3 h-100">
                                            <div class="d-flex align-items-start justify-content-between">
                                                <div>
                                                    <div class="fw-bold">{{ $tpl->name }}</div>
                                                    <div class="small text-muted">
                                                        Ukuran: {{ $tpl->paper_width_mm }}×{{ $tpl->paper_height_mm }} mm
                                                    </div>
                                                </div>
                                                @if($tpl->is_active)
                                                    <span class="badge bg-success">AKTIF</span>
                                                @endif
                                            </div>

                                            <div class="d-flex gap-2 mt-3 flex-wrap">
                                                <a class="btn btn-outline-primary btn-sm" href="{{ route('kta-templates.builder', $tpl) }}">
                                                    <i class="bi bi-arrows-move me-1"></i>Builder
                                                </a>
                                                <form method="POST" action="{{ route('kta-templates.active', $tpl) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="btn {{ $tpl->is_active ? 'btn-outline-secondary' : 'btn-success' }} btn-sm">
                                                        @if($tpl->is_active)
                                                            <i class="bi bi-x-circle me-1"></i>Nonaktifkan
                                                        @else
                                                            <i class="bi bi-check2-circle me-1"></i>Aktifkan
                                                        @endif
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('kta-templates.destroy', $tpl) }}" onsubmit="return confirm('Hapus template ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger btn-sm">
                                                        <i class="bi bi-trash me-1"></i>Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4">
                                {{ $templates->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

