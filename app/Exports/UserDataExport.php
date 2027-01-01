<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class UserDataExport implements FromCollection, WithColumnWidths, WithDrawings, WithEvents, WithHeadings
{
    /** @var Collection<int, User> */
    private Collection $users;

    public function collection(): Collection
    {
        $this->users = User::query()
            ->whereDoesntHave('roles', fn ($query) => $query->where('name', 'Admin'))
            ->with(['residentialAddress', 'originAddress', 'father', 'mother', 'guardianContact', 'educations'])
            ->orderBy('name')
            ->get();

        return $this->users->map(fn (User $user): array => [
            null,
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
            $user->father?->address,
            $user->father?->phone,
            $user->mother?->name,
            $user->mother?->status,
            $user->mother?->address,
            $user->mother?->phone,
            $user->guardianContact?->name,
            $user->guardianContact?->status,
            $user->guardianContact?->address,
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
            $user->job,
            $user->workplace,
            $user->satuan,
            $user->jabatan,
            $user->nta,
            $user->tahun_masuk_pramuka_usu,
            $user->nama_omantaru,
            $user->golongan,
            $user->tingkatan,
            filled($user->kta_path) ? Storage::disk('public_storage')->url($user->kta_path) : null,
            $user->is_active ? 'Ya' : 'Tidak',
        ]);
    }

    public function headings(): array
    {
        return [
            'Foto', 'Nama Lengkap', 'Nama Panggilan', 'Email', 'Jenis Pengguna', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin', 'Agama', 'Golongan Darah', 'Hobi', 'Jumlah Saudara', 'Nomor HP', 'WhatsApp', 'Status Perkawinan',
            'Domisili Negara', 'Domisili Provinsi', 'Domisili Kota/Kabupaten', 'Domisili Kecamatan', 'Domisili Kelurahan/Desa', 'Domisili RT', 'Domisili RW', 'Domisili Kode Pos', 'Domisili Jalan',
            'Asal Negara', 'Asal Provinsi', 'Asal Kota/Kabupaten', 'Asal Kecamatan', 'Asal Kelurahan/Desa', 'Asal RT', 'Asal RW', 'Asal Kode Pos', 'Asal Jalan',
            'Nama Ayah', 'Status Ayah', 'Alamat Ayah', 'HP Ayah', 'Nama Ibu', 'Status Ibu', 'Alamat Ibu', 'HP Ibu', 'Nama Wali', 'Status Wali', 'Alamat Wali', 'HP Wali',
            'Status Pendidikan', 'Riwayat Pendidikan (S1/S2/S3/Profesi)', 'Pekerjaan', 'Instansi Tempat Bekerja',
            'Satuan', 'Jabatan', 'NTA', 'Tahun Masuk Pramuka USU', 'Nama Omantaru', 'Golongan', 'Tingkatan', 'KTA', 'Akun Aktif',
        ];
    }

    /** @return array<int, Drawing> */
    public function drawings(): array
    {
        $drawings = [];

        foreach (($this->users ?? collect())->values() as $index => $user) {
            if (blank($user->avatar_path) || ! Storage::disk('public_storage')->exists($user->avatar_path)) {
                continue;
            }

            $drawing = new Drawing;
            $drawing->setName('Foto '.$user->name);
            $drawing->setDescription('Foto profil '.$user->name);
            $drawing->setPath(Storage::disk('public_storage')->path($user->avatar_path));
            $drawing->setHeight(72);
            $drawing->setCoordinates('A'.($index + 2));
            $drawing->setOffsetX(8);
            $drawing->setOffsetY(6);
            $drawings[] = $drawing;
        }

        return $drawings;
    }

    /** @return array<string, int> */
    public function columnWidths(): array
    {
        return ['A' => 16, 'B' => 28, 'C' => 20, 'D' => 30, 'J' => 16, 'AU' => 38];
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

                for ($row = 2; $row <= $lastRow; $row++) {
                    $sheet->getRowDimension($row)->setRowHeight(66);
                }

                $sheet->freezePane('B2');
                $sheet->setAutoFilter('A1:'.$lastColumn.$lastRow);
            },
        ];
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
