<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\PesertaDidik;

class PesertaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $peserta = $this->route('pesertum');
        $pesertaId = $peserta instanceof PesertaDidik ? $peserta->id : (is_numeric($peserta) ? (int) $peserta : null);
        $user = $this->user();

        return [
            'nik' => [
                'required',
                'digits:16',
                function ($attribute, $value, $fail) use ($pesertaId) {
                    // Custom validation for encrypted NIK
                    $allPeserta = PesertaDidik::all();
                    foreach ($allPeserta as $p) {
                        if ($p->nik === $value && ($pesertaId === null || $p->id !== $pesertaId)) {
                            $fail('NIK sudah terdaftar dalam sistem.');
                            return;
                        }
                    }
                },
            ],
            'nama_lengkap' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:60',
            'tgl_lahir' => 'required|date|before:today',
            'agama' => 'required|string|max:20',
            'nisn' => [
                'nullable',
                'digits:10',
                Rule::unique('peserta_didik', 'nisn')->ignore($pesertaId),
            ],
            'alamat_lengkap' => 'required|string',
            'desa_kelurahan' => 'required|string|max:60',
            'kecamatan' => 'required|string|max:60',
            'kabupaten_kota' => 'required|string|max:60',
            'no_telp' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'nama_orang_tua' => 'required|string|max:100',
            'no_telp_ortu' => 'required|string|max:20',
            'id_club' => [
                'required',
                'exists:clubs,id',
                function ($attribute, $value, $fail) use ($user) {
                    if ($user?->role === 'admin_club' && (int) $value !== (int) $user->id_club) {
                        $fail('Admin Club hanya dapat mendaftarkan peserta ke club miliknya.');
                    }
                },
            ],
            'foto' => $this->isMethod('POST') ? 'required|image|mimes:jpg,jpeg,png|max:2048' : 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tgl_berlaku_sd' => 'required|date|after:today',
            'posisi_bermain' => 'nullable|string|max:40',
            'tinggi_badan' => 'nullable|integer',
            'berat_badan' => 'nullable|integer',
            'rt_rw' => 'nullable|string|max:10',
            'kode_pos' => 'nullable|string|max:10',
        ];
    }
}
