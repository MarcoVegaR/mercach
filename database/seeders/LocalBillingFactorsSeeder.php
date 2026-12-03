<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Local;
use Illuminate\Database\Seeder;
use RuntimeException;

class LocalBillingFactorsSeeder extends Seeder
{
    private const CODES_BY_FACTOR = [
        '1.50' => [
            'AM-01', 'AM-02', 'AM-03', 'AM-04', 'AM-05', 'AM-06', 'AM-07', 'AM-08', 'AM-09', 'AM-10', 'AM-11', 'AM-12',
            'BM-01', 'BM-02', 'BM-03', 'BM-04', 'BM-05', 'BM-06', 'BM-07', 'BM-08', 'BM-09', 'BM-10', 'BM-11',
            'BM-15', 'BM-16', 'BM-17', 'BM-18', 'BM-20',
            'CM-01', 'CM-06', 'CM-09', 'CM-10', 'CM-11', 'CM-15', 'CM-16', 'CM-17', 'CM-18', 'CM-19', 'CM-20',
            'CM-21', 'CM-22', 'CM-23', 'CM-24', 'CM-25', 'CM-26', 'CM-27', 'CM-28', 'CM-29', 'CM-30', 'CM-31', 'CM-32', 'CM-33', 'CM-34',
            'DM-05', 'DM-06', 'DM-09', 'DM-10', 'DM-11', 'DM-12', 'DM-13', 'DM-14', 'DM-15', 'DM-16',
            'DM-23', 'DM-24', 'DM-25', 'DM-26', 'DM-27', 'DM-28', 'DM-29', 'DM-30', 'DM-31', 'DM-32', 'DM-33', 'DM-34',
        ],
        '2.50' => [
            'A-04', 'A-05', 'A-07', 'A-08', 'A-09', 'A-10', 'A-11', 'A-12', 'A-13', 'A-14', 'A-15', 'A-16', 'A-17', 'A-18', 'A-19', 'A-20',
            'A-23', 'A-24', 'A-25', 'A-26', 'A-27', 'A-29', 'A-30', 'A-31', 'A-32', 'A-33', 'A-35', 'A-36', 'A-37', 'A-38',
            'B-01', 'B-02', 'B-03', 'B-04', 'B-05', 'B-06', 'B-07', 'B-08', 'B-09', 'B-10', 'B-11', 'B-12',
            'B-13', 'B-14', 'B-15', 'B-16', 'B-17', 'B-18', 'B-19', 'B-20', 'B-21', 'B-22', 'B-23', 'B-24',
            'B-25', 'B-26', 'B-27', 'B-28', 'B-29', 'B-30', 'B-31', 'B-32', 'B-33', 'B-34', 'B-35', 'B-36',
            'B-37', 'B-38', 'B-39', 'B-40', 'B-41', 'B-42', 'B-43', 'B-44', 'B-45', 'B-46',
            'BM-12', 'BM-13', 'BM-14',
            'C-01', 'C-02', 'C-03', 'C-04', 'C-05', 'C-06', 'C-07', 'C-08', 'C-09', 'C-10', 'C-11', 'C-12',
            'C-13', 'C-14', 'C-15', 'C-16', 'C-17', 'C-20', 'C-21', 'C-22', 'C-23', 'C-24', 'C-25',
            'C-28', 'C-29', 'C-30', 'C-31', 'C-32', 'C-33', 'C-34', 'C-35', 'C-36', 'C-37', 'C-38', 'C-39',
            'C-40', 'C-41', 'C-42', 'C-43', 'C-44', 'C-45', 'C-46',
            'D-02', 'D-03', 'D-04', 'D-05', 'D-06', 'D-07', 'D-08', 'D-09', 'D-10', 'D-11', 'D-12',
            'D-13', 'D-14', 'D-15', 'D-16', 'D-17', 'D-18', 'D-19', 'D-20', 'D-21', 'D-22', 'D-23', 'D-24',
            'D-25', 'D-26', 'D-27', 'D-28', 'D-29', 'D-30', 'D-31', 'D-32', 'D-33', 'D-34', 'D-35', 'D-36',
            'D-37', 'D-38', 'D-39', 'D-40', 'D-41', 'D-42', 'D-43', 'D-44', 'D-45', 'D-46',
            'DM-17', 'DM-18', 'DM-19', 'DM-20', 'DM-21',
            'E-01', 'E-02', 'E-03', 'E-04', 'E-05', 'E-06', 'E-07', 'E-08', 'E-09', 'E-11', 'E-12',
            'E-13', 'E-14', 'E-15', 'E-16', 'E-17', 'E-18', 'E-19', 'E-20', 'E-21', 'E-22', 'E-23', 'E-24',
            'E-25', 'E-26', 'E-27', 'E-28', 'E-29', 'E-30', 'E-31', 'E-32', 'E-33', 'E-34', 'E-35', 'E-36',
            'E-37', 'E-38', 'E-39', 'E-40', 'E-41', 'E-42', 'E-43', 'E-44',
            'F-01', 'F-02', 'F-03', 'F-04', 'F-05', 'F-06', 'F-07', 'F-08', 'F-09', 'F-10', 'F-11', 'F-12',
            'F-13', 'F-14', 'F-15', 'F-16', 'F-17', 'F-18', 'F-19', 'F-20', 'F-21', 'F-22', 'F-23', 'F-24',
            'F-25', 'F-26', 'F-27', 'F-28', 'F-29', 'F-30', 'F-31', 'F-32', 'F-34', 'F-35', 'F-36',
            'F-37', 'F-38', 'F-39', 'F-40', 'F-41', 'F-42', 'F-43', 'F-44',
        ],
        '15.00' => ['DM-03', 'DM-04'],
        '18.00' => [
            'BM-22', 'BM-23', 'CM-02',
            'GM-04', 'GM-04A', 'GM-05', 'GM-06', 'GM-07', 'GM-08', 'GM-09', 'GM-10', 'GM-11', 'GM-12',
            'GM-13', 'GM-14', 'GM-15', 'GM-16', 'GM-17', 'GM-18', 'GM-19', 'GM-21', 'GM-22', 'GM-23', 'GM-24',
            'GM-25', 'GM-26', 'GM-27', 'GM-28', 'GM-29',
            'HM-03', 'HM-03A', 'HM-04', 'HM-05', 'HM-06', 'HM-07', 'HM-08', 'HM-09', 'HM-10',
            'HM-13', 'HM-14', 'HM-15', 'HM-16', 'HM-17', 'HM-18', 'HM-20', 'HM-20A', 'HM-21', 'HM-22',
            'HM-23', 'HM-24', 'HM-25', 'HM-27',
            'I-01', 'I-02', 'I-03', 'I-04', 'I-05', 'I-06', 'I-07', 'I-08', 'I-09', 'I-10', 'I-11',
            'J-02', 'J-03', 'J-04', 'J-05', 'J-06', 'J-07', 'J-08', 'J-09', 'J-10', 'J-11', 'J-12',
            'K-01', 'K-02', 'K-03', 'L-01', 'L-02', 'L-03', 'L-04',
        ],
        '20.00' => [
            'A-01', 'A-02', 'A-03', 'A-06',
            'G-00', 'G-01', 'G-13', 'G-14', 'G-15A', 'G-15B', 'G-18', 'G-19', 'G-20', 'G-21A', 'G-21B',
            'H-01A', 'H-02', 'H-02A', 'H-19', 'H-20', 'H-21', 'H-22', 'H-23', 'HM-11',
        ],
        '30.00' => [
            'AM-13', 'AM-14', 'AM-15', 'AM-16', 'AM-17', 'AM-18', 'AM-19', 'AM-20', 'AM-21',
            'BM-19', 'BM-21', 'CM-04', 'DM-22',
            'G-03', 'G-05', 'G-06', 'G-07', 'G-08', 'G-09', 'G-10', 'G-11', 'G-12', 'G-17', 'GM-01', 'GM-02', 'GM-03',
            'H-03', 'H-04', 'H-05', 'H-06', 'H-07', 'H-08', 'H-09', 'H-10', 'H-11', 'H-12', 'H-13', 'H-14', 'H-15',
            'H-16', 'H-16A', 'H-17', 'HM-01', 'HM-02', 'K-04',
        ],
        '35.00' => ['G-01A', 'H-18'],
        '50.00' => [
            'FL-01', 'FL-02', 'FL-03', 'FL-04', 'FL-05', 'FL-06', 'FL-07',
            'FL-08', 'FL-09', 'FL-10', 'FL-11', 'FL-12', 'PLZ-01',
        ],
        '150.00' => ['OFICINA TERRAZA'],
        '200.00' => ['LOCAL 6', 'LOCAL 7', 'LOCAL 8'],
        '300.00' => ['LOCAL TERRAZA'],
    ];

    public function run(): void
    {
        $codes = array_merge(...array_values(self::CODES_BY_FACTOR));
        $duplicates = array_keys(array_filter(array_count_values($codes), fn (int $count): bool => $count > 1));

        if ($duplicates !== []) {
            throw new RuntimeException('Códigos de local duplicados: '.implode(', ', $duplicates));
        }

        (new Local)->getConnection()->transaction(function () use ($codes): void {
            $locals = Local::query()
                ->whereIn('code', $codes)
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['code', 'billing_factor'])
                ->keyBy('code');

            $missing = array_diff($codes, $locals->keys()->all());
            if ($missing !== []) {
                throw new RuntimeException('Locales no encontrados: '.implode(', ', $missing));
            }

            foreach (self::CODES_BY_FACTOR as $factor => $localCodes) {
                $conflicts = array_filter($localCodes, function (string $code) use ($locals, $factor): bool {
                    $current = $locals[$code]->billing_factor;

                    return $current !== null && (string) $current !== $factor;
                });

                if ($conflicts !== []) {
                    throw new RuntimeException('Locales con un factor diferente al esperado ('.$factor.'): '.implode(', ', $conflicts));
                }
            }

            foreach (self::CODES_BY_FACTOR as $factor => $localCodes) {
                Local::query()
                    ->whereIn('code', $localCodes)
                    ->whereNull('billing_factor')
                    ->toBase()
                    ->update(['billing_factor' => $factor]);
            }
        });
    }
}
