<?php

namespace Database\Seeders;

use App\Enums\UserKind;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class PesertaDidikUsersSeeder extends SpreadsheetAccountsSeeder
{
    public function run(): void
    {
        $password = $this->defaultPassword();

        foreach ($this->spreadsheetRows('Data Peserta Didik.xlsx', 1) as $row) {
            $email = $this->email($row, 'alamat email', 'Data Peserta Didik.xlsx');
            $name = $this->text($row, 'nama lengkap');
            if ($name === null) {
                throw new RuntimeException('Missing name in Data Peserta Didik.xlsx, row '.($row['_row_number'] ?? 'unknown').'.');
            }

            DB::transaction(function () use ($row, $email, $name, $password): void {
                $user = $this->saveAccount([
                    'name' => $name,
                    'nickname' => $this->text($row, 'nama panggilan'),
                    'email' => $email,
                    'jenis_user' => UserKind::PesertaDidik->value,
                    'gender' => $this->text($row, 'jenis kelamin'),
                    'birth_place' => $this->text($row, 'tempat lahir'),
                    'birth_date' => $this->birthDate($row, 'tanggal lahir', 'Data Peserta Didik.xlsx'),
                    'blood_type' => $this->text($row, 'golongan darah'),
                    'religion' => $this->text($row, 'agama'),
                    'whatsapp_number' => $this->phone($row, 'nomor whatsapp'),
                    'hobby' => $this->text($row, 'hobi'),
                    'marital_status' => $this->text($row, 'status perkawinan'),
                    'education_status' => $this->educationStatus($this->text($row, 'status')),
                    'job' => $this->text($row, 'pekerjaan'),
                    'workplace' => $this->text($row, 'instansi tempat bekerja'),
                    'nta' => $this->text($row, 'nta'),
                    'jabatan' => $this->text($row, 'jabatan'),
                    'satuan' => $this->text($row, 'satuan'),
                    'tahun_masuk_pramuka_usu' => $this->integer($row, 'tahun masuk pramuka usu', 'Data Peserta Didik.xlsx'),
                    'nama_omantaru' => $this->text($row, 'nama omantaru'),
                    'golongan' => $this->text($row, 'golongan'),
                    'tingkatan' => $this->text($row, 'tingkatan'),
                    ...$this->profilePhotoAttributes($name),
                    'is_active' => true,
                ], $password);

                $this->syncEducation($user, $row);
                $this->syncGuardian($user, $row, 'father', 'nama lengkap_2', 'status_2', 'nomor hp');
                $this->syncGuardian($user, $row, 'mother', 'nama lengkap_3', 'status_3', 'nomor hp_2');
            });
        }
    }

    private function educationStatus(?string $status): ?string
    {
        if ($status === null) {
            return null;
        }

        return match (Str::lower($status)) {
            'mahasiswa aktif', 'mahasiswa' => 'Mahasiswa',
            'alumni' => 'Alumni',
            'bukan mahasiswa' => 'Bukan Mahasiswa',
            default => throw new RuntimeException("Unknown education status in Data Peserta Didik.xlsx: {$status}"),
        };
    }

    private function syncEducation(User $user, array $row): void
    {
        if (! \in_array($user->getAttribute('education_status'), ['Mahasiswa', 'Alumni'], true)) {
            return;
        }

        $program = $this->text($row, 'program studi');
        $education = [
            'education_level' => $this->educationLevel($program),
            'nim' => $this->text($row, 'nim isi (-) jika tidak ada'),
            'kampus' => $this->text($row, 'asal kampus'),
            'fakultas' => $this->text($row, 'fakultas'),
            'program_studi' => $program,
        ];

        if (collect($education)->except('education_level')->every(fn ($value) => $value === null)) {
            return;
        }

        $user->educations()->updateOrCreate(
            ['education_level' => $education['education_level']],
            $education,
        );
    }

    private function educationLevel(?string $program): string
    {
        $program = Str::lower($program ?? '');

        return match (true) {
            str_contains($program, 'profesi') => 'Profesi',
            preg_match('/\b(s3|doktor)\b/u', $program) === 1 => 'Doktor',
            preg_match('/\b(s2|magister)\b/u', $program) === 1 => 'Magister',
            default => 'Sarjana',
        };
    }

    private function syncGuardian(
        User $user,
        array $row,
        string $type,
        string $nameColumn,
        string $statusColumn,
        string $phoneColumn,
    ): void {
        $guardian = [
            'name' => $this->text($row, $nameColumn),
            'status' => $this->text($row, $statusColumn),
            'phone' => $this->phone($row, $phoneColumn),
        ];

        if (collect($guardian)->every(fn ($value) => $value === null)) {
            return;
        }

        $user->guardians()->updateOrCreate(
            ['guardian_type' => $type],
            $guardian,
        );
    }
}
