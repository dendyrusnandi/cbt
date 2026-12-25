<?php

namespace App\Imports;

use App\Models\DetailbankessayModel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithValidation;

class BankessayImport implements ToModel, WithHeadingRow, SkipsEmptyRows, WithValidation
{

    public function  __construct($kode)
    {
        $this->kode = $kode;
    }

    public function rules(): array
    {
        return [
            'soal' => ['required'],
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
        return new DetailbankessayModel([
            'kode'    => $this->kode,
            'soal'    => $row['soal'],
            'pg_1'    => '',
            'pg_2'    => '',
            'pg_3'    => '',
            'pg_4'    => '',
            'pg_5'    => '',
            'jawaban' => '',
        ]);
    }
}
