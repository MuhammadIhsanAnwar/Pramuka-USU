<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class UnitMemberOrdering
{
    public static function apply(Builder $query): Builder
    {
        return $query
            ->orderByRaw("CASE
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'gugus depan%' THEN 0
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'ambalan%' THEN 1
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'racana%' THEN 2
                ELSE 3
            END")
            ->orderByRaw("CASE
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'gugus depan%' THEN LOWER(TRIM(satuan))
                ELSE ''
            END")
            ->orderByRaw("CASE LOWER(TRIM(COALESCE(satuan, '')))
                WHEN 'ambalan soetan koemala pontas' THEN 0
                WHEN 'ambalan rasuna said' THEN 1
                WHEN 'racana soetan koemala pontas' THEN 0
                WHEN 'racana rasuna said' THEN 1
                ELSE 2
            END")
            ->orderByRaw("CASE
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'gugus depan%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'ketua%' THEN 0
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'gugus depan%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'pembina%' THEN 1
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'ambalan%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'pradana%' THEN 0
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'ambalan%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'pemangku adat%' THEN 1
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'ambalan%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'kerani%' THEN 2
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'ambalan%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'bendahara%' THEN 3
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'ambalan%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'ketua bidang%' THEN 4
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'ambalan%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'anggota%' THEN 5
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'racana%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'ketua bidang%' THEN 4
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'racana%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'ketua%' THEN 0
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'racana%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'pemangku adat%' THEN 1
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'racana%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'sekretaris%' THEN 2
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'racana%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'bendahara%' THEN 3
                WHEN LOWER(TRIM(COALESCE(satuan, ''))) LIKE 'racana%'
                    AND LOWER(TRIM(COALESCE(jabatan, ''))) LIKE 'anggota%' THEN 5
                ELSE 6
            END")
            ->orderByRaw("LOWER(TRIM(COALESCE(name, ''))) ASC");
    }

    /** @param array<int, array<string, mixed>> $members
     *  @return array<int, array<string, mixed>>
     */
    public static function sortRows(array $members): array
    {
        usort($members, static function (array $left, array $right): int {
            $leftUnit = (string) ($left['satuan'] ?? '');
            $rightUnit = (string) ($right['satuan'] ?? '');

            return [
                self::categoryRank($leftUnit),
                self::unitSortKey($leftUnit),
                self::positionRank($leftUnit, (string) ($left['jabatan'] ?? '')),
                Str::lower((string) ($left['name'] ?? '')),
            ] <=> [
                self::categoryRank($rightUnit),
                self::unitSortKey($rightUnit),
                self::positionRank($rightUnit, (string) ($right['jabatan'] ?? '')),
                Str::lower((string) ($right['name'] ?? '')),
            ];
        });

        return array_values($members);
    }

    private static function categoryRank(string $unit): int
    {
        $unit = Str::lower(trim($unit));

        return match (true) {
            Str::startsWith($unit, 'gugus depan') => 0,
            Str::startsWith($unit, 'ambalan') => 1,
            Str::startsWith($unit, 'racana') => 2,
            default => 3,
        };
    }

    private static function unitSortKey(string $unit): string
    {
        $unit = Str::lower(trim($unit));

        if (Str::startsWith($unit, 'gugus depan')) {
            return $unit;
        }

        return match ($unit) {
            'ambalan soetan koemala pontas', 'racana soetan koemala pontas' => '0',
            'ambalan rasuna said', 'racana rasuna said' => '1',
            default => '2'.$unit,
        };
    }

    private static function positionRank(string $unit, string $position): int
    {
        $unit = Str::lower(trim($unit));
        $position = Str::lower(trim($position));

        if (Str::startsWith($unit, 'gugus depan')) {
            return match (true) {
                Str::startsWith($position, 'ketua') => 0,
                Str::startsWith($position, 'pembina') => 1,
                default => 2,
            };
        }

        if (Str::startsWith($unit, 'ambalan')) {
            return match (true) {
                Str::startsWith($position, 'pradana') => 0,
                Str::startsWith($position, 'pemangku adat') => 1,
                Str::startsWith($position, 'kerani') => 2,
                Str::startsWith($position, 'bendahara') => 3,
                Str::startsWith($position, 'ketua bidang') => 4,
                Str::startsWith($position, 'anggota') || $position === '' => 5,
                default => 6,
            };
        }

        if (Str::startsWith($unit, 'racana')) {
            return match (true) {
                Str::startsWith($position, 'ketua bidang') => 4,
                Str::startsWith($position, 'ketua') => 0,
                Str::startsWith($position, 'pemangku adat') => 1,
                Str::startsWith($position, 'sekretaris') => 2,
                Str::startsWith($position, 'bendahara') => 3,
                Str::startsWith($position, 'anggota') || $position === '' => 5,
                default => 6,
            };
        }

        return 0;
    }
}
