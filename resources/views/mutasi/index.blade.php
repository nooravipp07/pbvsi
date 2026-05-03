<x-app-layout>
    <x-slot name="header">
        {{ __('Riwayat & Pengajuan Mutasi Atlet') }}
    </x-slot>

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-bold"><i class="bi bi-arrow-left-right me-2"></i>Daftar Mutasi Atlet</h5>
            @if(in_array(Auth::user()->role, ['admin_club', 'admin_pengcab', 'superadmin']))
                <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPilihAtlet">
                    <i class="bi bi-plus-lg me-2"></i>Ajukan Mutasi Baru
                </button>
            @endif
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tgl Pengajuan</th>
                                <th>Atlet</th>
                                <th>Jenis</th>
                                <th>Asal / Tujuan</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mutasi as $m)
                            <tr>
                                <td class="ps-3">{{ $m->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="fw-bold">{{ $m->peserta->nama_lengkap }}</div>
                                    <small class="text-muted">{{ $m->peserta->no_registrasi }}</small>
                                </td>
                                <td>
                                    @php
                                        $badgeClass = [
                                            'pindah' => 'bg-info',
                                            'keluar' => 'bg-danger',
                                            'pinjam' => 'bg-warning text-dark'
                                        ];
                                    @endphp
                                    <span class="badge {{ $badgeClass[$m->jenis_mutasi] }} text-uppercase">
                                        {{ $m->jenis_mutasi }}
                                    </span>
                                </td>
                                <td>
                                    <div class="small">
                                        <span class="text-muted">Dari:</span> {{ $m->clubAsal->nama_club }}<br>
                                        @if($m->id_club_tujuan)
                                            <span class="text-muted">Ke:</span> {{ $m->clubTujuan->nama_club }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $statusBadge = [
                                            'pending' => 'bg-secondary',
                                            'approved' => 'bg-success',
                                            'rejected' => 'bg-danger'
                                        ];
                                    @endphp
                                    <span class="badge {{ $statusBadge[$m->status] }}">
                                        {{ strtoupper($m->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    @if($m->status === 'pending' && in_array(Auth::user()->role, ['superadmin', 'admin_pengcab']))
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalApprove{{ $m->id }}">
                                            Verifikasi
                                        </button>

                                        <!-- Modal Approve/Reject -->
                                        <div class="modal fade" id="modalApprove{{ $m->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Verifikasi Mutasi</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('mutasi.approve', $m->id) }}" method="POST">
                                                        @csrf @method('PATCH')
                                                        <div class="modal-body text-start">
                                                            <p>Apakah Anda yakin ingin menyetujui mutasi ini?</p>
                                                            <div class="mb-3">
                                                                <label class="form-label">Catatan (Opsional)</label>
                                                                <textarea name="catatan_admin" class="form-control" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" name="action" value="reject" class="btn btn-danger" onclick="this.form.action='{{ route('mutasi.reject', $m->id) }}'">Tolak</button>
                                                            <button type="submit" name="action" value="approve" class="btn btn-success">Setujui</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <button class="btn btn-outline-secondary btn-sm" disabled>
                                            <i class="bi bi-info-circle"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Tidak ada data mutasi.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($mutasi->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $mutasi->links() }}
            </div>
            @endif
        </div>
    </div>

    @if(in_array(Auth::user()->role, ['admin_club', 'admin_pengcab', 'superadmin']))
    <!-- Modal Pilih Atlet -->
    <div class="modal fade" id="modalPilihAtlet" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pilih Atlet untuk Mutasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if(Auth::user()->role === 'admin_club')
                    <div class="alert alert-info small">
                        Pilih atlet dari club Anda ({{ Auth::user()->club->nama_club }}) yang ingin dimutasi.
                    </div>
                    @else
                    <div class="alert alert-warning small">
                        Pilih atlet dari club manapun untuk mengajukan mutasi.
                    </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-sm table-hover datatable">
                            <thead>
                                <tr>
                                    <th>No. Reg</th>
                                    <th>Nama Lengkap</th>
                                    <th>Club Asal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $atletQuery = \App\Models\PesertaDidik::with('club')->where('status', 'aktif');
                                    if(Auth::user()->role === 'admin_club') {
                                        $atletQuery->where('id_club', Auth::user()->id_club);
                                    }
                                    $atlets = $atletQuery->get();
                                @endphp
                                @forelse($atlets as $atlet)
                                <tr>
                                    <td><code>{{ $atlet->no_registrasi }}</code></td>
                                    <td>{{ $atlet->nama_lengkap }}</td>
                                    <td>{{ $atlet->club->nama_club }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('mutasi.create', ['peserta_id' => $atlet->id]) }}" class="btn btn-primary btn-sm">
                                            Pilih
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">Tidak ada atlet aktif yang tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
