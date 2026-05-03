<?php

namespace App\Http\Requests;

use App\Models\Club;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClubRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $club = $this->route('club');
        $clubId = $club instanceof Club ? $club->id : $club;

        return [
            'kode_club' => [
                'required',
                'max:10',
                Rule::unique('clubs', 'kode_club')->ignore($clubId),
            ],
            'nama_club' => 'required|max:100',
            'nama_ketua' => 'required|max:100',
            'alamat_domisili' => 'required',
            'kepemilikan_lapangan' => 'required|in:sewa,milik_sendiri',
            'alamat_latihan' => 'required',
            'kecamatan' => 'required|max:60',
            'pelatih' => 'nullable|array|max:5',
            'pelatih.*.nama_pelatih' => 'nullable|string|max:100',
            'pelatih.*.status' => 'nullable|in:aktif,nonaktif',
        ];
    }
}
