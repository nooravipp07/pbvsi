<x-app-layout>
    <x-slot name="header">
        {{ isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}
    </x-slot>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-person-gear me-2"></i>Formulir Data Pengguna</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ isset($user) ? route('user.update', $user->id) : route('user.store') }}" method="POST">
                            @csrf
                            @if(isset($user)) @method('PUT') @endif

                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password {{ isset($user) ? '(Opsional)' : '*' }}</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" {{ isset($user) ? '' : 'required' }}>
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    @if(isset($user)) <div class="form-text small">Kosongkan jika tidak ingin merubah password.</div> @endif
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                                </div>
                            </div>

                            <div class="row" x-data="{ role: '{{ old('role', $user->role ?? 'admin_club') }}' }">
                                <div class="col-md-6 mb-3">
                                    <label for="role" class="form-label">Role Akses <span class="text-danger">*</span></label>
                                    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" x-model="role" required>
                                        <option value="superadmin">SuperAdmin</option>
                                        <option value="admin_pengcab">Admin Pengcab</option>
                                        <option value="admin_club">Admin Club</option>
                                    </select>
                                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3" x-show="role === 'admin_club'">
                                    <label for="id_club" class="form-label">Assign Club <span class="text-danger">*</span></label>
                                    <select class="form-select @error('id_club') is-invalid @enderror" id="id_club" name="id_club" :required="role === 'admin_club'">
                                        <option value="">Pilih Club...</option>
                                        @foreach($clubs as $club)
                                            <option value="{{ $club->id }}" {{ old('id_club', $user->id_club ?? '') == $club->id ? 'selected' : '' }}>{{ $club->nama_club }}</option>
                                        @endforeach
                                    </select>
                                    @error('id_club') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Status Akun Aktif</label>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary py-2 fw-bold">
                                    <i class="bi bi-save me-2"></i>{{ isset($user) ? 'Simpan Perubahan' : 'Daftarkan Pengguna' }}
                                </button>
                                <a href="{{ route('user.index') }}" class="btn btn-light border py-2">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
