<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use RuntimeException;

abstract class SpreadsheetAccountsSeeder extends Seeder
{
    private const PROFILE_PHOTO_ALIASES = [
        'srirachmasharaswatyamdpar' => 'srirachmasharasawatyamdpar',
        'yuliapratiwiss' => 'yuliapratiwissgr',
    ];

    private ?array $profilePhotoIndex = null;

    protected function spreadsheetRows(string $filename, int $headerRowIndex): \Generator
    {
        $path = database_path('seeders/'.$filename);

        if (! is_file($path)) {
            throw new RuntimeException("Spreadsheet not found: {$path}");
        }

        $sheet = IOFactory::load($path)->getActiveSheet();
        $lastColumn = $sheet->getHighestDataColumn();
        $lastRow = $sheet->getHighestDataRow();
        $rows = $sheet->rangeToArray("A1:{$lastColumn}{$lastRow}", null, false, true, false);

        if (! \array_key_exists($headerRowIndex, $rows)) {
            throw new RuntimeException("Header row not found in {$filename}.");
        }

        $headerKeys = [];
        $headerCounts = [];
        foreach ($rows[$headerRowIndex] as $column => $header) {
            if (! \is_string($header)) {
                continue;
            }

            $key = Str::lower(Str::squish($header));
            if ($key === '') {
                continue;
            }

            $headerCounts[$key] = ($headerCounts[$key] ?? 0) + 1;
            $headerKeys[$column] = $headerCounts[$key] === 1
                ? $key
                : $key.'_'.$headerCounts[$key];
        }

        foreach ($rows as $rowIndex => $values) {
            if ($rowIndex <= $headerRowIndex) {
                continue;
            }

            $record = [];
            foreach ($headerKeys as $column => $key) {
                $record[$key] = $values[$column] ?? null;
            }

            if (collect($record)->every(fn ($value) => $value === null || \is_string($value) && trim($value) === '')) {
                continue;
            }

            $record['_row_number'] = $rowIndex + 1;
            yield $record;
        }
    }

    protected function text(array $row, string $column): ?string
    {
        $value = $row[$column] ?? null;
        if (! \is_scalar($value)) {
            return null;
        }

        $value = preg_replace('/\p{Cf}/u', '', (string) $value) ?? (string) $value;
        $value = trim($value);

        if ($value === '' || \in_array(Str::lower($value), ['-', '_', '—', 'n/a'], true)) {
            return null;
        }

        return $value;
    }

    protected function email(array $row, string $column, string $filename): string
    {
        $email = $this->text($row, $column);
        if ($email === null || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $rowNumber = $row['_row_number'] ?? 'unknown';
            throw new RuntimeException("Invalid or missing email in {$filename}, row {$rowNumber}.");
        }

        return Str::lower($email);
    }

    protected function phone(array $row, string $column): ?string
    {
        $value = $this->text($row, $column);
        if ($value === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $value);

        return $digits === '' ? null : $digits;
    }

    protected function birthDate(array $row, string $column, string $filename): ?string
    {
        $value = $this->text($row, $column);
        if ($value === null) {
            return null;
        }

        if (is_numeric($value)) {
            return Date::excelToDateTimeObject((float) $value)->format('Y-m-d');
        }

        if (preg_match('/^(\d{1,2})\s+([[:alpha:]]+)\s+(\d{4})$/u', Str::lower($value), $matches) === 1) {
            $months = [
                'januari' => 1,
                'februari' => 2,
                'maret' => 3,
                'april' => 4,
                'mei' => 5,
                'juni' => 6,
                'juli' => 7,
                'agustus' => 8,
                'september' => 9,
                'oktober' => 10,
                'november' => 11,
                'desember' => 12,
            ];
            $month = $months[$matches[2]] ?? null;
            $day = (int) $matches[1];
            $year = (int) $matches[3];

            if ($month !== null && checkdate($month, $day, $year)) {
                return \sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        $rowNumber = $row['_row_number'] ?? 'unknown';
        throw new RuntimeException("Invalid birth date in {$filename}, row {$rowNumber}: {$value}");
    }

    protected function integer(array $row, string $column, string $filename): ?int
    {
        $value = $this->text($row, $column);
        if ($value === null) {
            return null;
        }

        if (! is_numeric($value)) {
            $rowNumber = $row['_row_number'] ?? 'unknown';
            throw new RuntimeException("Invalid number in {$filename}, row {$rowNumber}, column {$column}.");
        }

        return (int) $value;
    }

    protected function profilePhotoPath(?string $name): ?string
    {
        if ($name === null) {
            return null;
        }

        $key = $this->normalizedName($name);
        if ($key === '') {
            return null;
        }

        $index = $this->profilePhotoIndex();
        $photoKey = self::PROFILE_PHOTO_ALIASES[$key] ?? $key;

        return $index[$photoKey] ?? null;
    }

    protected function profilePhotoAttributes(?string $name): array
    {
        $path = $this->profilePhotoPath($name);

        return $path === null ? [] : ['avatar_path' => $path];
    }

    protected function saveAccount(array $attributes, string $password): User
    {
        $user = User::withTrashed()->firstOrNew(['email' => $attributes['email']]);
        if ($user->trashed()) {
            $user->restore();
        }

        $user->fill($attributes);
        if (blank($user->getAttribute('uuid'))) {
            $user->setAttribute('uuid', (string) Str::uuid());
        }
        $user->password = Hash::make($password);
        $user->save();

        if (! $user->hasRole(RoleName::User->value)) {
            $user->assignRole(RoleName::User->value);
        }

        return $user;
    }

    protected function defaultPassword(): string
    {
        $password = config('seeded_accounts.default_password');
        if (! \is_string($password) || $password === '') {
            throw new RuntimeException('Set SEEDED_ACCOUNTS_PASSWORD before running the spreadsheet account seeders.');
        }

        return $password;
    }

    private function profilePhotoIndex(): array
    {
        if ($this->profilePhotoIndex !== null) {
            return $this->profilePhotoIndex;
        }

        $directory = public_path('storage/foto_profil');
        if (! File::isDirectory($directory)) {
            throw new RuntimeException("Profile photo directory not found: {$directory}");
        }

        $this->profilePhotoIndex = [];
        foreach (File::files($directory) as $file) {
            if (! \in_array(Str::lower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                continue;
            }

            $key = $this->normalizedName($file->getFilenameWithoutExtension());
            if ($key !== '') {
                $this->profilePhotoIndex[$key] = 'foto_profil/'.$file->getFilename();
            }
        }

        return $this->profilePhotoIndex;
    }

    private function normalizedName(string $name): string
    {
        return preg_replace('/[^a-z0-9]/', '', Str::lower(Str::ascii($name))) ?? '';
    }
}
