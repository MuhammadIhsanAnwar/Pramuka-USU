<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceMatrixExport implements FromArray, WithStyles
{
    /**
     * @var array<int, array<int, string|int|null>>
     */
    private array $rows = [];

    /**
     * @var array<int, int>
     */
    private array $headerRows = [];

    /**
     * @param  array<int, array<string, mixed>>  $months
     */
    public function __construct(array $months)
    {
        foreach ($months as $month) {
            $this->rows[] = ['Bulan: '.$month['name']];
            $headers = ['Nama', 'Satuan', 'Jabatan', 'NTA'];

            foreach ($month['activities'] as $activity) {
                $headers[] = $activity['column_label'];
            }

            array_push($headers, 'Hi', 'He', 'Ai', 'Ae', 'Aktif Internal (%)', 'Aktif Eksternal (%)');
            $this->rows[] = $headers;
            $this->headerRows[] = count($this->rows);

            foreach ($month['members'] as $member) {
                $row = [$member['name'], $member['satuan'], $member['jabatan'], $member['nta']];

                foreach ($month['activities'] as $activity) {
                    $row[] = $member['cells'][$activity['key']] ?? '';
                }

                array_push(
                    $row,
                    $member['hi'],
                    $member['he'],
                    $member['ai'],
                    $member['ae'],
                    $member['internal_percentage'],
                    $member['external_percentage'],
                );
                $this->rows[] = $row;
            }

            $this->rows[] = [];
        }

        if ($this->rows === []) {
            $this->rows[] = ['Tidak ada data untuk diunduh.'];
        }
    }

    /**
     * @return array<int, array<int, string|int|null>>
     */
    public function array(): array
    {
        return $this->rows;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function styles(Worksheet $sheet): array
    {
        $styles = [];

        foreach ($this->headerRows as $row) {
            $styles[$row] = [
                'font' => ['bold' => true, 'color' => ['rgb' => '5D4037']],
                'fill' => ['fillType' => 'solid', 'color' => ['rgb' => 'F5F5DC']],
                'alignment' => ['horizontal' => 'center'],
            ];
        }

        return $styles;
    }
}
