<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Suppress heading casing and whitespace by slug-like search keys
        $nis = $row['nis'] ?? $row['nis_siswa'] ?? $row['nomor_induk_siswa'] ?? $row['nomor_induk'] ?? null;
        $name = $row['nama'] ?? $row['nama_siswa'] ?? $row['name'] ?? $row['name_siswa'] ?? null;

        if (!$nis || !$name) {
            return null;
        }

        // Avoid duplicate NIS
        $existing = User::where('nis', $nis)->first();
        if ($existing) {
            return null;
        }

        return new User([
            'name' => $name,
            'nis' => $nis,
            'email' => null, // Email is nullable for students as they log in with NIS
            'password' => Hash::make((string) $nis), // Password awal siswa = NIS
            'role' => 'siswa',
            'must_change_password' => true,
        ]);
    }
}
