<?php

namespace Database\Seeders;

use App\Enums\UserKind;
use Illuminate\Support\Facades\DB;

class PembinaUsersSeeder extends SpreadsheetAccountsSeeder
{
    public function run(): void
    {
        $password = $this->defaultPassword();

        foreach ($this->spreadsheetRows('Data Pembina.xlsx', 0) as $row) {
            $email = $this->email($row, 'email', 'Data Pembina.xlsx');
            $name = $this->text($row, 'nama lengkap dan gelar');
            if ($name === null) {
                throw new \RuntimeException('Missing name in Data Pembina.xlsx, row '.($row['_row_number'] ?? 'unknown').'.');
            }

            DB::transaction(function () use ($row, $email, $name, $password): void {
                $this->saveAccount([
                    'name' => $name,
                    'email' => $email,
                    'jenis_user' => UserKind::Pembina->value,
                    'nta' => $this->text($row, 'nta'),
                    'jabatan' => $this->text($row, 'jabatan'),
                    'satuan' => $this->text($row, 'satuan'),
                    ...$this->profilePhotoAttributes($name),
                    'is_active' => true,
                ], $password);
            });
        }
    }
}
