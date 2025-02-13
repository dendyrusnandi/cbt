<?php

namespace App\Imports;

use App\Models\DetailbankpgModel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithValidation;

class BankBenarSalahImport implements ToModel, WithHeadingRow, SkipsEmptyRows, WithValidation
{

    public function  __construct($kode)
    {
        $this->kode = $kode;
    }

    public function rules(): array
    {
        return [
            'soal' => ['required'],
            // 'pg_1' => ['required'],
            // 'pg_2' => ['required'],
            // 'pg_3' => ['required'],
            // 'pg_4' => ['required'],
            // 'pg_5' => ['required'],
            'jawaban' => ['required'],
        ];
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new DetailbankpgModel([
            'kode'    => $this->kode,
            'soal'    => $row['soal'],
            'pg_1'    => 'B. Benar',
            'pg_2'    => 'S. Salah',
            'pg_3'    => '',
            'pg_4'    => '',
            'pg_5'    => '',
            'jawaban' => empty($row['jawaban']) || is_null($row['jawaban']) ? 'B' : strtoupper(preg_replace('/[^B-Bb-bS-Ss-s]/', '', $row['jawaban'])),
        ]);
    }
}
