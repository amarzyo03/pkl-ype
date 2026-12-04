<?php

namespace Database\Seeders;

use App\Models\mapelModel;
use Illuminate\Database\Seeder;

class mapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mapel = [
            [
                'kode' => 'mtk',
                'nama' => 'Matematika',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'ank',
                'nama' => 'Penjasorkes',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'bj',
                'nama' => 'Bahasa Jepang',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'pnc',
                'nama' => 'Pendidikan Pancasila',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'bing',
                'nama' => 'Bahasa Inggris',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'jwa',
                'nama' => 'Bahasa Jawa',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'paibp',
                'nama' => 'Pend. Agama Islam & Budi Pekerti',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'pakbp',
                'nama' => 'Pend. Agama Kristen & Budi Pekerti',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'sej',
                'nama' => 'Sejarah',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'kik',
                'nama' => 'Kreativitas, Inovasi, dan Kewirausahaan',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'bind',
                'nama' => 'Bahasa Indonesia',
                'jenis' => 'skk',
            ],
            [
                'kode' => 'ak',
                'nama' => 'Akuntansi Keuangan',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'ka',
                'nama' => 'Komputer Akuntansi',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'apjdm',
                'nama' => 'Akuntansi PJDM',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'pj',
                'nama' => 'Perpajakan',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'kb',
                'nama' => 'Komunikasi Bisnis',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'pbr',
                'nama' => 'Pengelolaan Bisnis Ritel',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'mkt',
                'nama' => 'Marketing',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'vm',
                'nama' => 'Visual Merchandising',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'cs',
                'nama' => 'Customer Service',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'padm',
                'nama' => 'Pengelolaan Adm. Umum',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'tp',
                'nama' => 'Teknologi Perkantoran',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'pk',
                'nama' => 'Pengelolaan Kearsipan',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'ktk',
                'nama' => 'Komunikasi Di Tempat Kerja',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'asj',
                'nama' => 'Administrasi Sistem Jaringan',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'kj',
                'nama' => 'Keamanan Jaringan',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'tjkn',
                'nama' => 'Teknologi Jaringan Kabel & Nirkabel',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'pkpj',
                'nama' => 'Pemasangan & Konfigurasi Perangkat Jaringan',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'ppj',
                'nama' => 'Perencanaan & Pengalamatan Jaringan',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'sskr',
                'nama' => 'Sistem Sasis Kendaraan Ringan',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'sekr',
                'nama' => 'Sistem Engine Kendaraan Ringan',
                'jenis' => 'produktif',
            ],
            [
                'kode' => 'skkr',
                'nama' => 'Sistem Kelistrikan Kendaraan Ringan',
                'jenis' => 'produktif',
            ],
        ];

        foreach ($mapel as $data) {
            mapelModel::updateOrCreate(
                ['kode' => $data['kode']],
                [
                    'nama' => $data['nama'],
                    'jenis' => $data['jenis'],
                ]
            );
        }
    }
}
