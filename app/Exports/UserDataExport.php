<?php

namespace App\Exports;

use App\Models\User;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterExport;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class UserDataExport implements FromCollection, WithColumnWidths, WithDrawings, WithEvents, WithHeadings
{
    /** @var Collection<int, User> */
    private Collection $users;

    /** @var array<int, string> */
    private array $temporaryImages = [];

    public function collection(): Collection
    {
        $this->users = User::query()
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'Admin'))
            ->with(['residentialAddress', 'originAddress', 'father', 'mother', 'guardianContact', 'educations'])
            ->orderBy('name')
            ->get();

        return $this->users->map(fn (User $user): array => [
            null,
            filled($user->qr_code_path) && filled($user->uuid) ? null : '-',
            $user->name,
            $user->nickname,
            $user->email,
            $user->jenis_user?->value ?? $user->jenis_user,
            $user->birth_place,
            $user->birth_date?->format('d/m/Y'),
            $user->gender,
            $user->religion,
            $user->blood_type,
            $user->hobby,
            $user->siblings_count,
            $user->phone,
            $user->whatsapp_number,
            $user->marital_status,
            $user->is_active ? 'Ya' : 'Tidak',
            $this->addressPart($user->residentialAddress, 'country'),
            $this->addressPart($user->residentialAddress, 'province'),
            $this->addressPart($user->residentialAddress, 'city'),
            $this->addressPart($user->residentialAddress, 'district'),
            $this->addressPart($user->residentialAddress, 'village'),
            $this->addressPart($user->residentialAddress, 'rt'),
            $this->addressPart($user->residentialAddress, 'rw'),
            $this->addressPart($user->residentialAddress, 'postal_code'),
            $this->addressPart($user->residentialAddress, 'street'),
            $this->addressPart($user->originAddress, 'country'),
            $this->addressPart($user->originAddress, 'province'),
            $this->addressPart($user->originAddress, 'city'),
            $this->addressPart($user->originAddress, 'district'),
            $this->addressPart($user->originAddress, 'village'),
            $this->addressPart($user->originAddress, 'rt'),
            $this->addressPart($user->originAddress, 'rw'),
            $this->addressPart($user->originAddress, 'postal_code'),
            $this->addressPart($user->originAddress, 'street'),
            $user->father?->name,
            $user->father?->status,
            $user->father?->phone,
            $user->mother?->name,
            $user->mother?->status,
            $user->mother?->phone,
            $user->guardianContact?->name,
            $user->guardianContact?->status,
            $user->guardianContact?->phone,
            $user->education_status,
            $user->educations
                ->sortBy(fn ($education): int => $this->educationSortOrder($education->education_level))
                ->map(fn ($education): string => collect([
                    match ($education->education_level) {
                        'Sarjana' => 'S1',
                        'Magister' => 'S2',
                        'Doktor' => 'S3',
                        default => $education->education_level,
                    },
                    $education->kampus,
                    $education->fakultas,
                    $education->program_studi,
                    $education->nim,
                ])->filter()->implode(' — '))
                ->implode("\n"),
            $user->satuan,
            $user->jabatan,
            $user->nta,
            $user->tahun_masuk_pramuka_usu,
            $user->nama_omantaru,
            $user->golongan,
            $user->tingkatan,
            $this->ktaCellValue($user),
            $user->job,
            $user->workplace,
        ]);
    }

    public function headings(): array
    {
        return [
            'Foto', 'QR Code', 'Nama Lengkap', 'Nama Panggilan', 'Email', 'Jenis Pengguna', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin', 'Agama', 'Golongan Darah', 'Hobi', 'Jumlah Saudara', 'Nomor HP', 'WhatsApp', 'Status Perkawinan', 'Akun Aktif',
            'Domisili Negara', 'Domisili Provinsi', 'Domisili Kota/Kabupaten', 'Domisili Kecamatan', 'Domisili Kelurahan/Desa', 'Domisili RT', 'Domisili RW', 'Domisili Kode Pos', 'Domisili Jalan',
            'Asal Negara', 'Asal Provinsi', 'Asal Kota/Kabupaten', 'Asal Kecamatan', 'Asal Kelurahan/Desa', 'Asal RT', 'Asal RW', 'Asal Kode Pos', 'Asal Jalan',
            'Nama Ayah', 'Status Ayah', 'HP Ayah', 'Nama Ibu', 'Status Ibu', 'HP Ibu', 'Nama Wali', 'Status Wali', 'HP Wali',
            'Status Pendidikan', 'Riwayat Pendidikan (S1/S2/S3/Profesi)',
            'Satuan', 'Jabatan', 'NTA', 'Tahun Masuk Pramuka USU', 'Nama Omantaru', 'Golongan', 'Tingkatan', 'KTA', 'Pekerjaan', 'Instansi Tempat Bekerja',
        ];
    }

    /** @return array<int, Drawing> */
    public function drawings(): array
    {
        $drawings = [];

        foreach (($this->users ?? collect())->values() as $index => $user) {
            $row = $index + 2;

            if (filled($user->avatar_path) && Storage::disk('public_storage')->exists($user->avatar_path)) {
                $drawings[] = $this->makeDrawing(
                    Storage::disk('public_storage')->path($user->avatar_path),
                    'Foto '.$user->name,
                    'Foto profil '.$user->name,
                    'A'.$row,
                );
            }

            if (filled($user->qr_code_path) && filled($user->uuid)) {
                $qrImagePath = $this->makeQrImage($user);

                if ($qrImagePath !== null) {
                    $drawings[] = $this->makeDrawing(
                        $qrImagePath,
                        'QR '.$user->name,
                        'QR Code profil '.$user->name,
                        'B'.$row,
                    );
                }
            }

            if (filled($user->kta_path) && $this->isImagePath($user->kta_path)) {
                $ktaImagePath = $this->prepareKtaImage($user->kta_path);

                if ($ktaImagePath !== null) {
                    $drawings[] = $this->makeDrawing(
                        $ktaImagePath,
                        'KTA '.$user->name,
                        'KTA Pramuka '.$user->name,
                        'BB'.$row,
                    );
                }
            }
        }

        return $drawings;
    }

    /** @return array<string, int> */
    public function columnWidths(): array
    {
        return [
            'A' => 16,
            'B' => 18,
            'C' => 28,
            'D' => 20,
            'E' => 30,
            'K' => 16,
            'AT' => 38,
            'BB' => 20,
            'BC' => 26,
            'BD' => 36,
        ];
    }

    /** @return array<class-string, callable> */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $lastColumn = $sheet->getHighestColumn();
                $lastRow = $sheet->getHighestRow();
                $sheet->getStyle('A1:'.$lastColumn.$lastRow)->getAlignment()->setVertical('center')->setWrapText(true);
                $sheet->getStyle('A1:'.$lastColumn.'1')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
                $sheet->getStyle('A1:'.$lastColumn.'1')->getFill()->setFillType('solid')->getStartColor()->setRGB('5D4037');
                $sheet->getRowDimension(1)->setRowHeight(32);

                if ($lastRow >= 2) {
                    $sheet->getStyle('A2:A'.$lastRow)->getAlignment()->setHorizontal('center');
                    $sheet->getStyle('B2:B'.$lastRow)->getAlignment()->setHorizontal('center');
                    $sheet->getStyle('BB2:BB'.$lastRow)->getAlignment()->setHorizontal('center');
                }

                for ($row = 2; $row <= $lastRow; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(90);

                    $user = $this->users->get($row - 2);

                    if (filled($user?->kta_path) && ! $this->isImagePath($user->kta_path)) {
                        $sheet->getCell('BB'.$row)->getHyperlink()->setUrl(Storage::disk('public_storage')->url($user->kta_path));
                    }
                }

                $sheet->freezePane('B2');
                $sheet->setAutoFilter('A1:'.$lastColumn.$lastRow);
            },
            AfterExport::class => function (): void {
                foreach ($this->temporaryImages as $path) {
                    if (is_file($path)) {
                        @unlink($path);
                    }
                }

                $this->temporaryImages = [];
            },
        ];
    }

    private function makeDrawing(string $path, string $name, string $description, string $coordinates): Drawing
    {
        $drawing = new Drawing;
        $drawing->setName($name);
        $drawing->setDescription($description);
        $drawing->setPath($path);
        $drawing->setHeight(72);
        $drawing->setCoordinates($coordinates);
        $drawing->setOffsetX(8);
        $drawing->setOffsetY(6);

        return $drawing;
    }

    private function makeQrImage(User $user): ?string
    {
        $path = tempnam(sys_get_temp_dir(), 'userdata-qr-');

        if ($path === false) {
            return null;
        }

        $this->temporaryImages[] = $path;
        $appUrl = rtrim(config('app.url', env('APP_URL', 'http://localhost')), '/');
        $profileUrl = sprintf('%s/member/%s', $appUrl, $user->uuid);
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'imageBase64' => false,
            'scale' => 6,
            'quietzoneSize' => 2,
        ]);

        (new QRCode($options))->render($profileUrl, $path);

        return $path;
    }

    private function isImagePath(string $path): bool
    {
        $absolutePath = Storage::disk('public_storage')->path($path);

        return Storage::disk('public_storage')->exists($path)
            && str_starts_with((string) @mime_content_type($absolutePath), 'image/');
    }

    private function prepareKtaImage(string $path): ?string
    {
        $absolutePath = Storage::disk('public_storage')->path($path);

        if (! Storage::disk('public_storage')->exists($path)) {
            return null;
        }

        $imageInfo = @getimagesize($absolutePath);

        if ($imageInfo === false) {
            return null;
        }

        if (($imageInfo[2] ?? null) !== IMAGETYPE_WEBP) {
            return $absolutePath;
        }

        if (! function_exists('imagecreatefromwebp')) {
            return null;
        }

        $source = @imagecreatefromwebp($absolutePath);
        $temporaryPath = tempnam(sys_get_temp_dir(), 'userdata-kta-');

        if ($source === false || $temporaryPath === false) {
            if ($source !== false) {
                imagedestroy($source);
            }

            return null;
        }

        imagepng($source, $temporaryPath);
        imagedestroy($source);
        $this->temporaryImages[] = $temporaryPath;

        return $temporaryPath;
    }

    private function ktaCellValue(User $user): ?string
    {
        if (blank($user->kta_path)) {
            return '-';
        }

        return $this->isImagePath($user->kta_path) ? null : 'Lihat KTA';
    }

    private function addressPart(?object $address, string $field): ?string
    {
        return $address?->{$field};
    }

    private function educationSortOrder(string $level): int
    {
        $order = array_search($level, ['Sarjana', 'Magister', 'Doktor', 'Profesi'], true);

        return $order === false ? 99 : $order;
    }
}
