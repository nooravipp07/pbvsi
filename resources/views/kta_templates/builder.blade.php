<x-app-layout>
    <x-slot name="header">
        {{ __('Builder Template KTA: ' . $template->name) }}
    </x-slot>

    @php
        $front = $template->front ?? ['bg_path' => null, 'elements' => []];
        $back = $template->back ?? ['bg_path' => null, 'elements' => []];

        $textDataSources = [
            'peserta.no_registrasi' => 'Peserta: No Registrasi',
            'peserta.nama_lengkap' => 'Peserta: Nama Lengkap',
            'peserta.nik' => 'Peserta: NIK',
            'peserta.nisn' => 'Peserta: NISN',
            'peserta.tempat_lahir' => 'Peserta: Tempat Lahir',
            'peserta.tgl_lahir' => 'Peserta: Tgl Lahir (raw)',
            'computed.ttl' => 'Computed: TTL (Bandung, 1 Maret 2013)',
            'computed.alamat' => 'Computed: Alamat (ringkas)',
            'club.nama_club' => 'Club: Nama Club',
            'club.nama_singkat' => 'Club: Nama Singkat',
            'peserta.posisi_bermain' => 'Peserta: Posisi Bermain',
            'settings.nama_ketua' => 'Setting: Nama Ketua',
            'settings.jabatan_ketua' => 'Setting: Jabatan Ketua',
        ];

        $imageSources = [
            'logo_pengcab' => 'Setting: Logo Pengcab',
            'cap_pengcab' => 'Setting: Cap Pengcab',
            'ttd_ketua' => 'Setting: TTD Ketua',
        ];
    @endphp

    <style>
        .kta-canvas {
            width: calc(85.6mm * 4);
            height: calc(54mm * 4);
            border: 1px dashed rgba(0,0,0,0.3);
            position: relative;
            background-size: cover;
            background-position: center;
            overflow: hidden;
            border-radius: 10px;
        }
        .el {
            position: absolute;
            cursor: move;
            user-select: none;
        }
        .el.active {
            outline: 2px solid #0d6efd;
            outline-offset: 2px;
        }
        .handle {
            position: absolute;
            right: -8px;
            bottom: -8px;
            width: 14px;
            height: 14px;
            background: #0d6efd;
            border: 2px solid #fff;
            border-radius: 50%;
            cursor: nwse-resize;
        }
    </style>

    <div class="container-fluid" x-data="ktaBuilder({
        templateId: {{ $template->id }},
        saveUrl: '{{ route('kta-templates.builder.save', $template) }}',
        widthMm: {{ (float)$template->paper_width_mm }},
        heightMm: {{ (float)$template->paper_height_mm }},
        front: @js($front),
        back: @js($back),
        textSources: @js($textDataSources),
        imageSources: @js($imageSources),
    })">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <div class="fw-bold"><i class="bi bi-sliders me-2"></i>Kontrol Template</div>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mode</label>
                            <select class="form-select" x-model="side">
                                <option value="front">Depan</option>
                                <option value="back">Belakang</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Upload Background (<span x-text="sideLabel"></span>)</label>
                            <form :action="bgUploadUrl" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                                @csrf
                                <input type="hidden" name="side" :value="side">
                                <input type="file" class="form-control form-control-sm" name="image" accept="image/*" required>
                                <button class="btn btn-outline-primary btn-sm">Upload</button>
                            </form>
                            <div class="form-text">Setelah upload, refresh halaman jika preview belum berubah.</div>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-dark" @click="addText()">
                                <i class="bi bi-type me-2"></i>Tambah Teks
                            </button>
                            <button class="btn btn-outline-dark" @click="addImageFromSettings()">
                                <i class="bi bi-image me-2"></i>Tambah Logo/Cap/TTD (dari Pengaturan KTA)
                            </button>
                            <button class="btn btn-outline-dark" @click="addDynamic('photo')">
                                <i class="bi bi-person-bounding-box me-2"></i>Tambah Foto Peserta
                            </button>
                            <button class="btn btn-outline-dark" @click="addDynamic('qr')">
                                <i class="bi bi-qr-code me-2"></i>Tambah QR
                            </button>
                            <button class="btn btn-outline-dark" @click="addLine()">
                                <i class="bi bi-dash-lg me-2"></i>Tambah Garis
                            </button>
                        </div>

                        <hr>

                        <template x-if="activeEl">
                            <div>
                                <div class="fw-bold mb-2">Properti Elemen</div>
                                <div class="mb-2">
                                    <label class="form-label small">X (mm)</label>
                                    <input class="form-control form-control-sm" type="number" step="0.1" x-model.number="activeEl.x">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small">Y (mm)</label>
                                    <input class="form-control form-control-sm" type="number" step="0.1" x-model.number="activeEl.y">
                                </div>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="form-label small">W (mm)</label>
                                        <input class="form-control form-control-sm" type="number" step="0.1" x-model.number="activeEl.w">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small">H (mm)</label>
                                        <input class="form-control form-control-sm" type="number" step="0.1" x-model.number="activeEl.h">
                                    </div>
                                </div>

                                <template x-if="activeEl.type === 'text'">
                                    <div class="mt-2">
                                        <label class="form-label small">Teks</label>
                                        <input class="form-control form-control-sm" x-model="activeEl.text">
                                        <label class="form-label small mt-2">Data Dinamis (opsional)</label>
                                        <select class="form-select form-select-sm" x-model="activeEl.dataKey">
                                            <option value="">(Tidak dinamis / gunakan teks manual)</option>
                                            <template x-for="[k, v] in Object.entries(textSources)" :key="k">
                                                <option :value="k" x-text="v"></option>
                                            </template>
                                        </select>
                                        <div class="row g-2 mt-1">
                                            <div class="col-6">
                                                <label class="form-label small">Ukuran (mm)</label>
                                                <input class="form-control form-control-sm" type="number" step="0.1" x-model.number="activeEl.fontSizeMm">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small">Warna</label>
                                                <input class="form-control form-control-sm" type="color" x-model="activeEl.color">
                                            </div>
                                        </div>
                                        <div class="mt-2 d-flex gap-2">
                                            <button class="btn btn-outline-danger btn-sm" @click="removeActive()"><i class="bi bi-trash me-1"></i>Hapus</button>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="activeEl.type === 'image'">
                                    <div class="mt-2">
                                        <label class="form-label small">Sumber Gambar</label>
                                        <select class="form-select form-select-sm" x-model="activeEl.srcKey">
                                            <option value="">(Pilih dari Pengaturan KTA)</option>
                                            <template x-for="[k, v] in Object.entries(imageSources)" :key="k">
                                                <option :value="k" x-text="v"></option>
                                            </template>
                                        </select>
                                        <div class="form-text">Elemen ini akan mengambil file dari menu Pengaturan KTA.</div>
                                        <div class="mt-2">
                                            <button class="btn btn-outline-danger btn-sm" @click="removeActive()"><i class="bi bi-trash me-1"></i>Hapus</button>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="activeEl.type !== 'text' && activeEl.type !== 'image'">
                                    <div class="mt-2">
                                        <button class="btn btn-outline-danger btn-sm" @click="removeActive()"><i class="bi bi-trash me-1"></i>Hapus</button>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <div class="d-grid mt-3">
                            <button class="btn btn-success" @click="save()">
                                <i class="bi bi-save me-2"></i>Simpan Template
                            </button>
                        </div>
                        <a href="{{ route('kta-templates.index') }}" class="btn btn-light border w-100 mt-2">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <div class="fw-bold"><i class="bi bi-bounding-box-circles me-2"></i>Kanvas KTA (<span x-text="sideLabel"></span>)</div>
                        <div class="small text-muted">Drag elemen untuk geser, tarik titik untuk resize.</div>
                    </div>
                    <div class="card-body">
                        <div class="kta-canvas mx-auto"
                             :style="`background-image: url('${canvasBgUrl}')`"
                             @mousedown="canvasMouseDown($event)">
                            <template x-for="el in currentElements" :key="el.id">
                                <div class="el"
                                     :class="{ 'active': activeId === el.id }"
                                     :style="elStyle(el)"
                                     @mousedown.stop="selectAndDrag(el, $event)">
                                    <template x-if="el.type === 'text'">
                                        <div :style="`font-size:${el.fontSizeMm}mm;color:${el.color};font-weight:${el.fontWeight||800};`" x-text="el.text"></div>
                                    </template>
                                    <template x-if="el.type === 'line'">
                                        <div :style="`width:100%;height:${Math.max(0.3, el.h)}mm;background:${el.color||'#0b4ea2'};`"></div>
                                    </template>
                                    <template x-if="el.type === 'photo'">
                                        <div class="bg-light border rounded w-100 h-100 d-flex align-items-center justify-content-center small text-muted">FOTO</div>
                                    </template>
                                    <template x-if="el.type === 'qr'">
                                        <div class="bg-white border rounded w-100 h-100 d-flex align-items-center justify-content-center small text-muted">QR</div>
                                    </template>
                                    <template x-if="el.type === 'image'">
                                        <div class="bg-light border rounded w-100 h-100 d-flex align-items-center justify-content-center small text-muted">IMG</div>
                                    </template>
                                    <div class="handle" @mousedown.stop="resizeStart(el, $event)"></div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function ktaBuilder(init) {
            const pxPerMm = 4; // canvas is 4x scale
            const nextId = () => 'el_' + Math.random().toString(16).slice(2);

            return {
                ...init,
                side: 'front',
                activeId: null,
                dragging: null,
                resizing: null,

                get sideLabel() { return this.side === 'front' ? 'Depan' : 'Belakang'; },
                get bgUploadUrl() { return '{{ route('kta-templates.background', $template) }}'; },

                get canvasBgUrl() {
                    const bgPath = (this.side === 'front' ? this.front.bg_path : this.back.bg_path);
                    if (!bgPath) return '';
                    return `{{ asset('storage') }}/${bgPath}`;
                },

                get currentElements() {
                    return (this.side === 'front' ? (this.front.elements || []) : (this.back.elements || []));
                },

                set currentElements(val) {
                    if (this.side === 'front') this.front.elements = val;
                    else this.back.elements = val;
                },

                get activeEl() {
                    return this.currentElements.find(e => e.id === this.activeId) || null;
                },

                elStyle(el) {
                    return `left:${el.x * pxPerMm}px;top:${el.y * pxPerMm}px;width:${el.w * pxPerMm}px;height:${el.h * pxPerMm}px;`;
                },

                addText() {
                    const els = this.currentElements.slice();
                    els.push({ id: nextId(), type: 'text', text: 'Teks Baru', dataKey: '', x: 10, y: 10, w: 30, h: 6, fontSizeMm: 2.8, color: '#1b4da6', fontWeight: 900, align: 'left' });
                    this.currentElements = els;
                },

                addImageFromSettings() {
                    const els = this.currentElements.slice();
                    els.push({ id: nextId(), type: 'image', srcType: 'setting', srcKey: 'logo_pengcab', x: 5, y: 5, w: 10, h: 10 });
                    this.currentElements = els;
                },

                addLine() {
                    const els = this.currentElements.slice();
                    els.push({ id: nextId(), type: 'line', x: 5, y: 12, w: 75, h: 0.5, color: '#0b4ea2' });
                    this.currentElements = els;
                },

                addDynamic(type) {
                    const els = this.currentElements.slice();
                    if (type === 'photo') els.push({ id: nextId(), type: 'photo', x: 6, y: 16, w: 25, h: 30 });
                    if (type === 'qr') els.push({ id: nextId(), type: 'qr', x: 10, y: 40, w: 12, h: 12 });
                    this.currentElements = els;
                },

                removeActive() {
                    if (!this.activeId) return;
                    this.currentElements = this.currentElements.filter(e => e.id !== this.activeId);
                    this.activeId = null;
                },

                selectAndDrag(el, ev) {
                    this.activeId = el.id;
                    this.dragging = { id: el.id, startX: ev.clientX, startY: ev.clientY, ox: el.x, oy: el.y };
                    window.addEventListener('mousemove', this.onMouseMove);
                    window.addEventListener('mouseup', this.onMouseUp);
                },

                resizeStart(el, ev) {
                    this.activeId = el.id;
                    this.resizing = { id: el.id, startX: ev.clientX, startY: ev.clientY, ow: el.w, oh: el.h };
                    window.addEventListener('mousemove', this.onMouseMove);
                    window.addEventListener('mouseup', this.onMouseUp);
                },

                onMouseMove: (ev) => {},
                onMouseUp: (ev) => {},

                canvasMouseDown() {
                    this.activeId = null;
                },

                save() {
                    fetch(this.saveUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            paper_width_mm: this.widthMm,
                            paper_height_mm: this.heightMm,
                            front: this.front,
                            back: this.back,
                        })
                    }).then(r => r.json()).then(() => {
                        alert('Template tersimpan');
                    }).catch(() => alert('Gagal menyimpan'));
                },

                init() {
                    this.onMouseMove = (ev) => {
                        if (this.dragging) {
                            const dx = (ev.clientX - this.dragging.startX) / pxPerMm;
                            const dy = (ev.clientY - this.dragging.startY) / pxPerMm;
                            const els = this.currentElements.map(e => {
                                if (e.id !== this.dragging.id) return e;
                                return { ...e, x: Math.max(0, this.dragging.ox + dx), y: Math.max(0, this.dragging.oy + dy) };
                            });
                            this.currentElements = els;
                        }
                        if (this.resizing) {
                            const dx = (ev.clientX - this.resizing.startX) / pxPerMm;
                            const dy = (ev.clientY - this.resizing.startY) / pxPerMm;
                            const els = this.currentElements.map(e => {
                                if (e.id !== this.resizing.id) return e;
                                return { ...e, w: Math.max(1, this.resizing.ow + dx), h: Math.max(1, this.resizing.oh + dy) };
                            });
                            this.currentElements = els;
                        }
                    };
                    this.onMouseUp = () => {
                        this.dragging = null;
                        this.resizing = null;
                        window.removeEventListener('mousemove', this.onMouseMove);
                        window.removeEventListener('mouseup', this.onMouseUp);
                    };
                }
            }
        }
    </script>
    @endpush
</x-app-layout>

