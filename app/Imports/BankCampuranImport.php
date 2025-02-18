<?php

namespace App\Imports;

use App\Models\DetailbankpgModel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithValidation;

class BankCampuranImport implements ToModel, WithHeadingRow, SkipsEmptyRows, WithValidation
{

    public function  __construct($kode)
    {
        $this->kode = $kode;
    }

    public function rules(): array
    {
        return [
            'soal' => ['required'],
            'tipe_soal' => ['required'],
            // 'pg_1' => ['required'],
            // 'pg_2' => ['required'],
            // 'pg_3' => ['required'],
            // 'pg_4' => ['required'],
            // 'pg_5' => ['required'],
            // 'jawaban' => ['required'],
        ];
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        if(trim($row['tipe_soal']) == 'PG') {
            if(!trim($row['pg_1']) || !trim($row['pg_2']) || !trim($row['pg_3']) || !trim($row['pg_4']) || !trim($row['pg_5']) || !trim($row['jawaban'])) {
                return null;
            }
            return new DetailbankpgModel([
                'kode'    => $this->kode,
                'soal'    => trim($row['soal']),
                'tipe_soal' => 1,
                'pg_1'    => 'A. ' . trim($row['pg_1']),
                'pg_2'    => 'B. ' . trim($row['pg_2']),
                'pg_3'    => 'C. ' . trim($row['pg_3']),
                'pg_4'    => 'D. ' . trim($row['pg_4']),
                'pg_5'    => 'E. ' . trim($row['pg_5']),
                'jawaban' => trim(strtoupper($row['jawaban'])),
            ]);
        } else if(trim($row['tipe_soal']) == 'PGMULTI') {
            if(!trim($row['pg_1']) || !trim($row['pg_2']) || !trim($row['pg_3']) || !trim($row['pg_4']) || !trim($row['pg_5']) || !trim($row['jawaban'])) {
                return null;
            }
            return new DetailbankpgModel([
                'kode'    => $this->kode,
                'soal'    => trim($row['soal']),
                'tipe_soal' => 11,
                'pg_1'    => 'A. ' . trim($row['pg_1']),
                'pg_2'    => 'B. ' . trim($row['pg_2']),
                'pg_3'    => 'C. ' . trim($row['pg_3']),
                'pg_4'    => 'D. ' . trim($row['pg_4']),
                'pg_5'    => 'E. ' . trim($row['pg_5']),
                'jawaban' => strtoupper(trim($row['jawaban'])),
            ]);
        } else if(trim($row['tipe_soal']) == 'BENARSALAH') {
            if(!trim($row['jawaban'])) {
                return null;
            }
            return new DetailbankpgModel([
                'kode'    => $this->kode,
                'soal'    => trim($row['soal']),
                'tipe_soal' => 12,
                'pg_1'    => 'B. Benar',
                'pg_2'    => 'S. Salah',
                'pg_3'    => '',
                'pg_4'    => '',
                'pg_5'    => '',
                'jawaban' => strtoupper(trim($row['jawaban'])),
            ]);
        } else if(trim($row['tipe_soal']) == 'MENCOCOKAN') {
            if(!trim($row['pg_1']) || !trim($row['pg_2'])) {
                return null;
            }

            
            $pg_1_arr = explode("\n", trim($row['pg_1']));
            $pg_2_arr = explode("\n", trim($row['pg_2']));
            $pg_3_arr = explode("\n", trim($row['pg_3']));

            $pernyataan = "";
            $pengecoh = "";
            $abcd = range('A', 'Z');
            $bobot = 0;
            foreach ($pg_1_arr as $index => $value) {
                if(isset($pg_2_arr[$index])) {
                    $bobot++;
                    $pernyataan .= $abcd[$index] . ". " . trim($value) . "" . $abcd[$index] . ". " . trim($pg_2_arr[$index]) . "\n";
                }
            }

            $pengecoh = $pg_3_arr;
            $pengecoh = array_map(function($value, $index) {
                $value = trim($value);
                return $index < 10 && !empty($value) ? $index . '. ' . $value : null;
            }, $pengecoh, array_keys($pengecoh));
            $pengecoh = array_filter($pengecoh);
            $pengecoh = implode("\n", $pengecoh);

            return new DetailbankpgModel([
                'kode'    => $this->kode,
                'soal'    => trim($row['soal']),
                'tipe_soal' => 13,
                'pg_1'    => $pernyataan,
                'pg_2'    => $pengecoh,
                'pg_3'    => '',
                'pg_4'    => '',
                'pg_5'    => '',
                'jawaban' => '',
                'bobot' => $bobot,
            ]);
        }
    }
}
