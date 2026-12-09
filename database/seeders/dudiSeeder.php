<?php

namespace Database\Seeders;

use App\Models\dudiModel;
use Illuminate\Database\Seeder;

class dudiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['id' => 1, 'nama' => 'BP3MI Jawa Tengah di Cilacap', 'alamat' => 'Jl. Soekarno Hatta No.144, Cilacap', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 45, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 2, 'nama' => 'Dinas Ketahanan Pangan Kab. Cilacap', 'alamat' => 'Jl. Langkap No. 1, Cilacap', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 23, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 3, 'nama' => 'Disdukcapil Kab. Cilacap', 'alamat' => 'Jl. Kalimantan, No. 72, Cilacap', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 23, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 4, 'nama' => 'Kantor BPJS Ketenagakerjaan Cab. Cilacap', 'alamat' => 'Jl. MT. Haryono No. 18, Cilacap', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 42, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 5, 'nama' => 'Kantor Imigrasi Kelas I TPI Cilacap', 'alamat' => 'Jl. Urip Sumoharjo No. 249, Cilacap', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 42, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 6, 'nama' => 'Kantor Kecamatan Adipala', 'alamat' => 'Jl. A. Yani No. 9, Adipala', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 10, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 7, 'nama' => 'Kantor Kecamatan Banyumas', 'alamat' => 'Jl. Kawadanan Lama No. 369, Banyumas', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 13, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 8, 'nama' => 'Kantor Kecamatan Binangun', 'alamat' => 'Jl. Jend. Sudirman No. 02, Binangun', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 4, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 9, 'nama' => 'Kantor Kecamatan Kebasen', 'alamat' => 'Jl. Raya PUK No. 50, Kebasen', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 11, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 10, 'nama' => 'Kantor Kecamatan Kemranjen', 'alamat' => 'Jl. Raya Wijahan No. 22, Kemranjen', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 37, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 11, 'nama' => 'Kantor Kecamatan Kesugihan', 'alamat' => 'Jl. Serayu Raya No. 23, Kesugihan', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 45, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 12, 'nama' => 'Kantor Kecamatan Kroya', 'alamat' => 'Jl. Jenderal Sudirman No. 246, Kroya', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 4, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 13, 'nama' => 'Kantor Kecamatan Maos', 'alamat' => 'Jl. Raya Maos No. 118, Maos', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 45, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 14, 'nama' => 'Kantor Kecamatan Nusawungu', 'alamat' => 'Jl. Jenderal Sudirman No. 66, Nusawungu', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 8, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 15, 'nama' => 'Kantor Kecamatan Sampang', 'alamat' => 'Jl. Raya Karangtengah No. 65, Sampang', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 11, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 16, 'nama' => 'Kantor Kecamatan Sumpiuh', 'alamat' => 'Jl. Kawedanan, No. 1, Sumpiuh', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 40, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 17, 'nama' => 'PLN ULP Kroya', 'alamat' => 'Jl. Jenderal Sudirman No. 204A, Kroya', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 6, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 18, 'nama' => 'Politeknik Negeri Cilacap', 'alamat' => 'Jl. Dr. Soetomo No.1, Cilacap', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 23, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 19, 'nama' => 'Polresta Cilacap', 'alamat' => 'Jl. Ir. H. Juanda No.18, Cilacap', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 42, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 20, 'nama' => 'RSU PKU Muhammadiyah Aghisna Kroya', 'alamat' => 'Jl. Yos Sudarso No. 1, Kroya', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 40, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 21, 'nama' => 'UIN SAIZU Purwokerto', 'alamat' => 'Jl. A. Yani No. 40A, Purwokerto', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 13, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 22, 'nama' => 'Universitas Muhammadiyah Purwokerto', 'alamat' => 'Jl. KH. Ahmad Dahlan, Dusun III, Purwokerto', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 13, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 23, 'nama' => 'UNSOED Purwokerto', 'alamat' => 'Jl. Profesor Dr. HR Boenjamin No. 708, Purwokerto', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 13, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 24, 'nama' => 'UPTD Puskesmas Adipala I', 'alamat' => 'Jl. Ahmad Yani No. 165, Adipala', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 10, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 25, 'nama' => 'UPTD Puskesmas Adipala II', 'alamat' => 'Jl. Raya Srandil No. 1610, Adipala', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 10, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 26, 'nama' => 'UPTD Puskesmas Binangun', 'alamat' => 'Jl. Jenderal Ahmad Yani No.15, Binangun', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 4, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 27, 'nama' => 'UPTD Puskesmas Kemranjen I', 'alamat' => 'Jl. Wijahan Utara No.1, Kemranjen', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 37, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 28, 'nama' => 'UPTD Puskesmas Kemranjen II', 'alamat' => 'Jl. Raya Perempatan Buntu, RT 04/01, Kemranjen', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 37, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 29, 'nama' => 'UPTD Puskesmas Kroya I', 'alamat' => 'Jl. Jenderal Sudirman No. 53, Kroya', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 6, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 30, 'nama' => 'UPTD Puskesmas Kroya II', 'alamat' => 'Jl. Temu Giring No. 1, Kroya', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 11, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 31, 'nama' => 'UPTD Puskesmas Nusawungu I', 'alamat' => 'Jl. Jenderal Sudirman No. 193, Nusawungu', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 8, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 32, 'nama' => 'UPTD Puskesmas Nusawungu II', 'alamat' => 'Jl. Gerilya, RT 02/04, Nusawungu', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 8, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 33, 'nama' => 'UPTD Puskesmas Sumpiuh I', 'alamat' => 'Jl. Raya Barat, RT 04/04, Sumpiuh', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 40, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 34, 'nama' => 'UPTD Yandukcapil Kroya', 'alamat' => 'Jl. Jenderal Sudirman No. 50, Kroya', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 2, 'id_guru' => 6, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 35, 'nama' => 'Berkah Jaya Sampang', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 3, 'id_guru' => 48, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 36, 'nama' => 'Rita Sokaraja', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 3, 'id_guru' => 48, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 37, 'nama' => 'Teguh Putra Mandiri Purwokerto', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 3, 'id_guru' => 48, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 38, 'nama' => 'Kato Kroya', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 3, 'id_guru' => 54, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 39, 'nama' => 'Rita Cilacap', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 3, 'id_guru' => 54, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 40, 'nama' => 'Galeri Rumah Kaca', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 3, 'id_guru' => 5, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 41, 'nama' => 'Jadi Baru Kroya', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 3, 'id_guru' => 5, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 42, 'nama' => 'Jadi Baru Sumpiuh', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 3, 'id_guru' => 5, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 43, 'nama' => 'Citra Komputer Kesugihan', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 35, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 44, 'nama' => 'Indiana Komputer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 35, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 45, 'nama' => 'Maju Computer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 35, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 46, 'nama' => 'Pt Puskomedia Indonesia Kreatif', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 32, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 47, 'nama' => 'Pt. Sekawan Global Komunika', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 32, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 48, 'nama' => 'N Net', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 41, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 49, 'nama' => 'Wifian Solution Kroya', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 41, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 50, 'nama' => 'Toner Com', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 12, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 51, 'nama' => 'Estall Com', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 12, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 52, 'nama' => 'Quatro Jaya Komputer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 12, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 53, 'nama' => 'Aruna Arumi Komputer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 31, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 54, 'nama' => 'Digital World Computer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 31, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 55, 'nama' => 'Pt Sahabat Corp Indonesia', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 9, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 56, 'nama' => 'Pt.Indo Telemedia Solusi Regional Cilacap', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 9, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 57, 'nama' => 'Viracomp', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 9, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 58, 'nama' => 'Brayan Computer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 25, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 59, 'nama' => 'Cyber Computer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 25, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 60, 'nama' => 'Gds Komputer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 25, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 61, 'nama' => 'Gumintang Berkah Rahayu', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 21, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 62, 'nama' => 'Markas Komputer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 21, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 63, 'nama' => 'New Generation Network', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 21, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 64, 'nama' => 'Fanky Computer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 14, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 65, 'nama' => 'Sb Komputer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 14, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 66, 'nama' => 'Bass Comp Cilacap', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 26, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 67, 'nama' => 'Fast Komputer', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 26, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 68, 'nama' => 'Radja Cctv', 'alamat' => '-', 'telp' => '-', 'pic' => '-', 'id_jurusan' => 4, 'id_guru' => 26, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
        ];

        dudiModel::insert($data);
    }
}
