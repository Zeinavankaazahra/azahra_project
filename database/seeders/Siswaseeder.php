<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Siswaseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Siswa::create([
            'kelas_id' => 'xi rpl 1',
            'nis' => '2124567',
            'nama_siswa' => 'zeina vanka azahra',
            'jenis_kelamin' => 'perempuan',
            'tanggal_lahir' => '21 september 2008',
            'alamat' => 'panawangan',
            'email' => 'zeinavankaazahra@gmail.com',
            'no_telepon' => '098766554',
        ]); 
    }
}
