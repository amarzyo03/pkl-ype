<?php

namespace Database\Seeders;

use App\Models\pendaftaranModel;
use Illuminate\Database\Seeder;

class pendaftaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['id_siswa' => 145, 'id_dudi' => 13, 'status' => 'disetujui'], // AINUN QIROM REGINA PUTRI -> Kantor Kecamatan Maos
            ['id_siswa' => 146, 'id_dudi' => 1, 'status' => 'disetujui'], // ALEXSA ELVIAYU -> BP3MI Jawa Tengah di Cilacap
            ['id_siswa' => 147, 'id_dudi' => 22, 'status' => 'disetujui'], // ALFIE RAYA NUR FADILLAH -> Universitas Muhammadiyah Purwokerto
            ['id_siswa' => 148, 'id_dudi' => 10, 'status' => 'disetujui'], // ALIFA NI\'MATUN HASANAH -> Kantor Kecamatan Kemranjen
            ['id_siswa' => 149, 'id_dudi' => 15, 'status' => 'disetujui'], // ALVITA DIYANTI -> Kantor Kecamatan Sampang
            ['id_siswa' => 150, 'id_dudi' => 12, 'status' => 'disetujui'], // ARMELIA RIZKI HABIBAH -> Kantor Kecamatan Kroya
            ['id_siswa' => 151, 'id_dudi' => 13, 'status' => 'disetujui'], // ASYIFA NUR ANDINI -> Kantor Kecamatan Maos
            ['id_siswa' => 152, 'id_dudi' => 14, 'status' => 'disetujui'], // AZZAHRA CINDY SAPUTRY -> Kantor Kecamatan Nusawungu
            ['id_siswa' => 153, 'id_dudi' => 18, 'status' => 'disetujui'], // CANTI NUR RAYNA FADILAH PRASTYO -> Politeknik Negeri Cilacap
            ['id_siswa' => 154, 'id_dudi' => 33, 'status' => 'disetujui'], // DESI PUSPITASARI -> UPTD Puskesmas Sumpiuh I
            ['id_siswa' => 155, 'id_dudi' => 30, 'status' => 'disetujui'], // DEVIN PRASTYO NUGROHO -> UPTD Puskesmas Kroya II
            ['id_siswa' => 156, 'id_dudi' => 6, 'status' => 'disetujui'], // ENDAH KUSUMAWARDANI -> Kantor Kecamatan Adipala
            ['id_siswa' => 157, 'id_dudi' => 20, 'status' => 'disetujui'], // ERIKA PUTRI -> RSU PKU Muhammadiyah Aghisna Kroya
            ['id_siswa' => 158, 'id_dudi' => 28, 'status' => 'disetujui'], // EVI PRATIWI -> UPTD Puskesmas Kemranjen II
            ['id_siswa' => 159, 'id_dudi' => 34, 'status' => 'disetujui'], // FATHYA AULIA RAYHANA -> UPTD Yandukcapil Kroya
            ['id_siswa' => 160, 'id_dudi' => 7, 'status' => 'disetujui'], // GENDHIS FATHIYA SHAFA RAMADHANI -> Kantor Kecamatan Banyumas
            ['id_siswa' => 161, 'id_dudi' => 15, 'status' => 'disetujui'], // HALIMAH TUSSADIYAH -> Kantor Kecamatan Sampang
            ['id_siswa' => 162, 'id_dudi' => 15, 'status' => 'disetujui'], // HENI FEBRIYANTI -> Kantor Kecamatan Sampang
            ['id_siswa' => 163, 'id_dudi' => 29, 'status' => 'disetujui'], // INTAN AULIA PUTRI -> UPTD Puskesmas Kroya I
            ['id_siswa' => 164, 'id_dudi' => 10, 'status' => 'disetujui'], // INTAN PURNAMA SARI -> Kantor Kecamatan Kemranjen
            ['id_siswa' => 165, 'id_dudi' => 4, 'status' => 'disetujui'], // JESIKA AULIA NOVITA -> Kantor BPJS Ketenagakerjaan Cab. Cilacap
            ['id_siswa' => 166, 'id_dudi' => 16, 'status' => 'disetujui'], // JIHAN ISNAENI -> Kantor Kecamatan Sumpiuh
            ['id_siswa' => 167, 'id_dudi' => 16, 'status' => 'disetujui'], // JUANITA AFIFAH AZZAHRO -> Kantor Kecamatan Sumpiuh
            ['id_siswa' => 168, 'id_dudi' => 25, 'status' => 'disetujui'], // JUNYANTIKA ARIANISA PUTRI -> UPTD Puskesmas Adipala II
            ['id_siswa' => 169, 'id_dudi' => 18, 'status' => 'disetujui'], // KHESYAH NURIYAH AWALUDIN -> Politeknik Negeri Cilacap
            ['id_siswa' => 170, 'id_dudi' => 31, 'status' => 'disetujui'], // KUWAT BUDI HARTINI -> UPTD Puskesmas Nusawungu I
            ['id_siswa' => 171, 'id_dudi' => 13, 'status' => 'disetujui'], // LATIEFAHTUL KHAERUNISA KHANIF -> Kantor Kecamatan Maos
            ['id_siswa' => 172, 'id_dudi' => 10, 'status' => 'disetujui'], // LULU ATUN NAFISAH -> Kantor Kecamatan Kemranjen
            ['id_siswa' => 173, 'id_dudi' => 29, 'status' => 'disetujui'], // LUTFI AWLIYA KHAYA -> UPTD Puskesmas Kroya I
            ['id_siswa' => 174, 'id_dudi' => 13, 'status' => 'disetujui'], // LUTHFITA NUR RIZKYANI PUTRI -> Kantor Kecamatan Maos
            ['id_siswa' => 175, 'id_dudi' => 2, 'status' => 'disetujui'], // MARSYA ALLFIONA SETIANI -> Dinas Ketahanan Pangan Kab. Cilacap
            ['id_siswa' => 176, 'id_dudi' => 30, 'status' => 'disetujui'], // MEISYA AYU AZIZAH -> UPTD Puskesmas Kroya II
            ['id_siswa' => 177, 'id_dudi' => 6, 'status' => 'disetujui'], // NAILA KAMALIA -> Kantor Kecamatan Adipala
            ['id_siswa' => 178, 'id_dudi' => 9, 'status' => 'disetujui'], // NANDA ALENA PUTRI -> Kantor Kecamatan Kebasen
            ['id_siswa' => 179, 'id_dudi' => 25, 'status' => 'disetujui'], // NANDA MAR\'ATUL KHUSNA -> UPTD Puskesmas Adipala II
            ['id_siswa' => 180, 'id_dudi' => 20, 'status' => 'disetujui'], // NINA KARTIKA PUTRI -> RSU PKU Muhammadiyah Aghisna Kroya
            ['id_siswa' => 181, 'id_dudi' => 27, 'status' => 'disetujui'], // RAFIKA DAMAYANTI -> UPTD Puskesmas Kemranjen I
            ['id_siswa' => 182, 'id_dudi' => 28, 'status' => 'disetujui'], // SATRIA DIKA PERMANA -> UPTD Puskesmas Kemranjen II
            ['id_siswa' => 183, 'id_dudi' => 22, 'status' => 'disetujui'], // SEFINA PUTRI KHASANAH -> Universitas Muhammadiyah Purwokerto
            ['id_siswa' => 184, 'id_dudi' => 33, 'status' => 'disetujui'], // SELFI RAMADANI -> UPTD Puskesmas Sumpiuh I
            ['id_siswa' => 185, 'id_dudi' => 3, 'status' => 'disetujui'], // SOFI OKTAFIANI -> Disdukcapil Kab. Cilacap
            ['id_siswa' => 186, 'id_dudi' => 10, 'status' => 'disetujui'], // SOLEKHA NUR ANDITI -> Kantor Kecamatan Kemranjen
            ['id_siswa' => 187, 'id_dudi' => 32, 'status' => 'disetujui'], // WYLDA WILLADATUS SOLIHAH -> UPTD Puskesmas Nusawungu II
            ['id_siswa' => 188, 'id_dudi' => 8, 'status' => 'disetujui'], // YUNI MAY SAROH -> Kantor Kecamatan Binangun
            ['id_siswa' => 189, 'id_dudi' => 16, 'status' => 'disetujui'], // ZAHRA AULIA FITRIYADI -> Kantor Kecamatan Sumpiuh
            ['id_siswa' => 190, 'id_dudi' => 27, 'status' => 'disetujui'], // ZASQIA DINI HARIMUKTI -> UPTD Puskesmas Kemranjen I
            ['id_siswa' => 191, 'id_dudi' => 21, 'status' => 'disetujui'], // ADILLA ZAHRA RAMADHANI A -> UIN SAIZU Purwokerto
            ['id_siswa' => 192, 'id_dudi' => 17, 'status' => 'disetujui'], // AFIFAH ATHALIA PUTRI -> PLN ULP Kroya
            ['id_siswa' => 193, 'id_dudi' => 34, 'status' => 'disetujui'], // AMIRA ZAHRA SALSABILA -> UPTD Yandukcapil Kroya
            ['id_siswa' => 194, 'id_dudi' => 15, 'status' => 'disetujui'], // ANDINI MUTIARA PUTRI -> Kantor Kecamatan Sampang
            ['id_siswa' => 195, 'id_dudi' => 13, 'status' => 'disetujui'], // ANNISA LUTFIANA ZAHRA -> Kantor Kecamatan Maos
            ['id_siswa' => 196, 'id_dudi' => 32, 'status' => 'disetujui'], // APRILIA ELMA SAPUTRI -> UPTD Puskesmas Nusawungu II
            ['id_siswa' => 197, 'id_dudi' => 30, 'status' => 'disetujui'], // ARISTA NUR\'AINI -> UPTD Puskesmas Kroya II
            ['id_siswa' => 198, 'id_dudi' => 4, 'status' => 'disetujui'], // AULIA ANGGITA SETIAWAN -> Kantor BPJS Ketenagakerjaan Cab. Cilacap
            ['id_siswa' => 199, 'id_dudi' => 8, 'status' => 'disetujui'], // AVALITA AGUSTINA RAHMADANI -> Kantor Kecamatan Binangun
            ['id_siswa' => 200, 'id_dudi' => 8, 'status' => 'disetujui'], // AVRILLIA DEWI SUWANDARI -> Kantor Kecamatan Binangun
            ['id_siswa' => 201, 'id_dudi' => 23, 'status' => 'disetujui'], // CHELSEA NOVITA ANGGRAENI -> UNSOED Purwokerto
            ['id_siswa' => 202, 'id_dudi' => 11, 'status' => 'disetujui'], // DEA SEPTIKHULFIAH -> Kantor Kecamatan Kesugihan
            ['id_siswa' => 203, 'id_dudi' => 2, 'status' => 'disetujui'], // DELLA ISTI IRAWAN -> Dinas Ketahanan Pangan Kab. Cilacap
            ['id_siswa' => 204, 'id_dudi' => 29, 'status' => 'disetujui'], // DESTANIA INTAN PERMATA -> UPTD Puskesmas Kroya I
            ['id_siswa' => 205, 'id_dudi' => 29, 'status' => 'disetujui'], // DEWI ANGGAR SARI -> UPTD Puskesmas Kroya I
            ['id_siswa' => 206, 'id_dudi' => 23, 'status' => 'disetujui'], // DIANA FITRI -> UNSOED Purwokerto
            ['id_siswa' => 207, 'id_dudi' => 11, 'status' => 'disetujui'], // ELIVIA IRVIANI -> Kantor Kecamatan Kesugihan
            ['id_siswa' => 208, 'id_dudi' => 12, 'status' => 'disetujui'], // FELYTA PUSPITASARI -> Kantor Kecamatan Kroya
            ['id_siswa' => 209, 'id_dudi' => 7, 'status' => 'disetujui'], // IKA APRILIA WIDATUL ULYA -> Kantor Kecamatan Banyumas
            ['id_siswa' => 210, 'id_dudi' => 6, 'status' => 'disetujui'], // IKE ANNESHA PUTRI -> Kantor Kecamatan Adipala
            ['id_siswa' => 211, 'id_dudi' => 33, 'status' => 'disetujui'], // INAYA AZMI NADHIFA -> UPTD Puskesmas Sumpiuh I
            ['id_siswa' => 212, 'id_dudi' => 12, 'status' => 'disetujui'], // LILIS NUR AISYAH -> Kantor Kecamatan Kroya
            ['id_siswa' => 213, 'id_dudi' => 22, 'status' => 'disetujui'], // MELIA DEWI SANTIKA -> Universitas Muhammadiyah Purwokerto
            ['id_siswa' => 214, 'id_dudi' => 12, 'status' => 'disetujui'], // MILIE NASUTION -> Kantor Kecamatan Kroya
            ['id_siswa' => 215, 'id_dudi' => 4, 'status' => 'disetujui'], // NAISYA RAHMADANI -> Kantor BPJS Ketenagakerjaan Cab. Cilacap
            ['id_siswa' => 216, 'id_dudi' => 17, 'status' => 'disetujui'], // OKTA NUR AISYAH -> PLN ULP Kroya
            ['id_siswa' => 217, 'id_dudi' => 17, 'status' => 'disetujui'], // RAHMAH AULIA PUTRI -> PLN ULP Kroya
            ['id_siswa' => 218, 'id_dudi' => 12, 'status' => 'disetujui'], // RISKA DEWI SAPUTRI -> Kantor Kecamatan Kroya
            ['id_siswa' => 219, 'id_dudi' => 25, 'status' => 'disetujui'], // RITA SOPIATUN -> UPTD Puskesmas Adipala II
            ['id_siswa' => 220, 'id_dudi' => 23, 'status' => 'disetujui'], // SEVIANA DEWI -> UNSOED Purwokerto
            ['id_siswa' => 221, 'id_dudi' => 32, 'status' => 'disetujui'], // SEZA AMINATI -> UPTD Puskesmas Nusawungu II
            ['id_siswa' => 222, 'id_dudi' => 10, 'status' => 'disetujui'], // SHAKILA KHANAZAH DARMAWAN -> Kantor Kecamatan Kemranjen
            ['id_siswa' => 223, 'id_dudi' => 6, 'status' => 'disetujui'], // SHOFI SEKAR WATI -> Kantor Kecamatan Adipala
            ['id_siswa' => 224, 'id_dudi' => 4, 'status' => 'disetujui'], // SULIS JULIANA SAFITRI -> Kantor BPJS Ketenagakerjaan Cab. Cilacap
            ['id_siswa' => 225, 'id_dudi' => 17, 'status' => 'disetujui'], // SYAFA DITI FEBIANA -> PLN ULP Kroya
            ['id_siswa' => 226, 'id_dudi' => 13, 'status' => 'disetujui'], // SYAFA KEKE KIRANI -> Kantor Kecamatan Maos
            ['id_siswa' => 227, 'id_dudi' => 19, 'status' => 'disetujui'], // SYAFIRA THALITA PUTRI -> Polresta Cilacap
            ['id_siswa' => 228, 'id_dudi' => 19, 'status' => 'disetujui'], // TIA SRI MULYANTI -> Polresta Cilacap
            ['id_siswa' => 229, 'id_dudi' => 23, 'status' => 'disetujui'], // TIARA BELLA -> UNSOED Purwokerto
            ['id_siswa' => 230, 'id_dudi' => 24, 'status' => 'disetujui'], // TIARA JULIANA NINGRUM -> UPTD Puskesmas Adipala I
            ['id_siswa' => 231, 'id_dudi' => 1, 'status' => 'disetujui'], // VAHRISA TIARA FITRI -> BP3MI Jawa Tengah di Cilacap
            ['id_siswa' => 232, 'id_dudi' => 4, 'status' => 'disetujui'], // VIKA MA\'RIFATUL HASANAH -> Kantor BPJS Ketenagakerjaan Cab. Cilacap
            ['id_siswa' => 233, 'id_dudi' => 24, 'status' => 'disetujui'], // YELI TRIYA NINGSIH -> UPTD Puskesmas Adipala I
            ['id_siswa' => 234, 'id_dudi' => 30, 'status' => 'disetujui'], // ZAHROTUL AFIFAH -> UPTD Puskesmas Kroya II
            ['id_siswa' => 235, 'id_dudi' => 21, 'status' => 'disetujui'], // ALLEN APRILIANA ARYANTI -> UIN SAIZU Purwokerto
            ['id_siswa' => 236, 'id_dudi' => 31, 'status' => 'disetujui'], // ALVIRA BUNGA FEBRIANA -> UPTD Puskesmas Nusawungu I
            ['id_siswa' => 237, 'id_dudi' => 24, 'status' => 'disetujui'], // ANISA JUNIA PUTRI -> UPTD Puskesmas Adipala I
            ['id_siswa' => 238, 'id_dudi' => 32, 'status' => 'disetujui'], // ANZAH MARCELINA -> UPTD Puskesmas Nusawungu II
            ['id_siswa' => 239, 'id_dudi' => 8, 'status' => 'disetujui'], // APRI SETIA WATI -> Kantor Kecamatan Binangun
            ['id_siswa' => 240, 'id_dudi' => 26, 'status' => 'disetujui'], // APRILLIA LISTIANINGSIH -> UPTD Puskesmas Binangun
            ['id_siswa' => 241, 'id_dudi' => 21, 'status' => 'disetujui'], // ARINA SALSABILA -> UIN SAIZU Purwokerto
            ['id_siswa' => 242, 'id_dudi' => 7, 'status' => 'disetujui'], // AYU MAISYA PUTRI -> Kantor Kecamatan Banyumas
            ['id_siswa' => 243, 'id_dudi' => 25, 'status' => 'disetujui'], // DEFI SULIA FATMAWATI -> UPTD Puskesmas Adipala II
            ['id_siswa' => 244, 'id_dudi' => 14, 'status' => 'disetujui'], // DWI OLIVIA -> Kantor Kecamatan Nusawungu
            ['id_siswa' => 245, 'id_dudi' => 11, 'status' => 'disetujui'], // EKA RISTINA MELANI -> Kantor Kecamatan Kesugihan
            ['id_siswa' => 246, 'id_dudi' => 9, 'status' => 'disetujui'], // FIRDHAH PUTIGA -> Kantor Kecamatan Kebasen
            ['id_siswa' => 247, 'id_dudi' => 24, 'status' => 'disetujui'], // FRISKA AURELIA PUTRI -> UPTD Puskesmas Adipala I
            ['id_siswa' => 248, 'id_dudi' => 28, 'status' => 'disetujui'], // HAFIFAH NURAENI -> UPTD Puskesmas Kemranjen II
            ['id_siswa' => 249, 'id_dudi' => 18, 'status' => 'disetujui'], // IKA MEI CAHYANI -> Politeknik Negeri Cilacap
            ['id_siswa' => 250, 'id_dudi' => 26, 'status' => 'disetujui'], // INA LESTARI -> UPTD Puskesmas Binangun
            ['id_siswa' => 251, 'id_dudi' => 14, 'status' => 'disetujui'], // ISMA TRI APRILIA -> Kantor Kecamatan Nusawungu
            ['id_siswa' => 252, 'id_dudi' => 31, 'status' => 'disetujui'], // LISNA JANATUL MA`WA -> UPTD Puskesmas Nusawungu I
            ['id_siswa' => 253, 'id_dudi' => 7, 'status' => 'disetujui'], // MUFIDAH NUR IZZATI -> Kantor Kecamatan Banyumas
            ['id_siswa' => 254, 'id_dudi' => 10, 'status' => 'disetujui'], // NABILA EKA PUTRI -> Kantor Kecamatan Kemranjen
            ['id_siswa' => 255, 'id_dudi' => 16, 'status' => 'disetujui'], // NI\'MATU SULISAH ROBINGAH -> Kantor Kecamatan Sumpiuh
            ['id_siswa' => 256, 'id_dudi' => 11, 'status' => 'disetujui'], // NISA FELICIA PUTRI -> Kantor Kecamatan Kesugihan
            ['id_siswa' => 257, 'id_dudi' => 22, 'status' => 'disetujui'], // NISRIN NAYLA FATMA -> Universitas Muhammadiyah Purwokerto
            ['id_siswa' => 258, 'id_dudi' => 14, 'status' => 'disetujui'], // OPCY SALWA OKTAVIANA -> Kantor Kecamatan Nusawungu
            ['id_siswa' => 259, 'id_dudi' => 14, 'status' => 'disetujui'], // RAFELLINA RAMADANI -> Kantor Kecamatan Nusawungu
            ['id_siswa' => 260, 'id_dudi' => 19, 'status' => 'disetujui'], // REFIANA YANUARDIAH -> Polresta Cilacap
            ['id_siswa' => 261, 'id_dudi' => 5, 'status' => 'disetujui'], // REVINKA RAMA GESVANI -> Kantor Imigrasi Kelas I TPI Cilacap
            ['id_siswa' => 262, 'id_dudi' => 12, 'status' => 'disetujui'], // RISTI ANI PUSPITA DEWI -> Kantor Kecamatan Kroya
            ['id_siswa' => 263, 'id_dudi' => 19, 'status' => 'disetujui'], // RIZKA WIDYA LESTARI -> Polresta Cilacap
            ['id_siswa' => 264, 'id_dudi' => 9, 'status' => 'disetujui'], // SABRINA AZ ZAHRA -> Kantor Kecamatan Kebasen
            ['id_siswa' => 265, 'id_dudi' => 31, 'status' => 'disetujui'], // SAFA ANJANI -> UPTD Puskesmas Nusawungu I
            ['id_siswa' => 266, 'id_dudi' => 9, 'status' => 'disetujui'], // SALSABILA SYAFA\' AULIA -> Kantor Kecamatan Kebasen
            ['id_siswa' => 267, 'id_dudi' => 4, 'status' => 'disetujui'], // SALSABILLA OKTAVIANA -> Kantor BPJS Ketenagakerjaan Cab. Cilacap
            ['id_siswa' => 268, 'id_dudi' => 27, 'status' => 'disetujui'], // SEPTI AYU WULANDARI -> UPTD Puskesmas Kemranjen I
            ['id_siswa' => 269, 'id_dudi' => 9, 'status' => 'disetujui'], // SILVIA WIDIA PUTRI -> Kantor Kecamatan Kebasen
            ['id_siswa' => 270, 'id_dudi' => 34, 'status' => 'disetujui'], // SINAR ING JULIYA -> UPTD Yandukcapil Kroya
            ['id_siswa' => 271, 'id_dudi' => 34, 'status' => 'disetujui'], // SYAFIYA NURUL LUTHFIANI -> UPTD Yandukcapil Kroya
            ['id_siswa' => 272, 'id_dudi' => 5, 'status' => 'disetujui'], // SYIFA NUR HIDAYAH -> Kantor Imigrasi Kelas I TPI Cilacap
            ['id_siswa' => 273, 'id_dudi' => 3, 'status' => 'disetujui'], // ULVA HASANAH -> Disdukcapil Kab. Cilacap
            ['id_siswa' => 274, 'id_dudi' => 8, 'status' => 'disetujui'], // VIENSKA WAHYU ANJANI -> Kantor Kecamatan Binangun
            ['id_siswa' => 275, 'id_dudi' => 14, 'status' => 'disetujui'], // VIVI PRIHANDINI -> Kantor Kecamatan Nusawungu
            ['id_siswa' => 276, 'id_dudi' => 8, 'status' => 'disetujui'], // WIDIA AGUSTINA SAFITRI -> Kantor Kecamatan Binangun
            ['id_siswa' => 277, 'id_dudi' => 9, 'status' => 'disetujui'], // WILDA JIHAN FAIZA -> Kantor Kecamatan Kebasen
            ['id_siswa' => 278, 'id_dudi' => 18, 'status' => 'disetujui'], // YUNITA AUNI RAHAYU -> Politeknik Negeri Cilacap
            ['id_siswa' => 279, 'id_dudi' => 35, 'status' => 'disetujui'], // ADINDA MILA RAHAR DIANI -> BERKAH JAYA SAMPANG
            ['id_siswa' => 280, 'id_dudi' => 35, 'status' => 'disetujui'], // AISAH PUTRI FEBIANTI -> BERKAH JAYA SAMPANG
            ['id_siswa' => 281, 'id_dudi' => 35, 'status' => 'disetujui'], // AISYAH NABILA -> BERKAH JAYA SAMPANG
            ['id_siswa' => 282, 'id_dudi' => 35, 'status' => 'disetujui'], // ALENTA NUR CHAYANTI -> BERKAH JAYA SAMPANG
            ['id_siswa' => 283, 'id_dudi' => 35, 'status' => 'disetujui'], // AL-FARAHIZAH FILYATUL AGATIA -> BERKAH JAYA SAMPANG
            ['id_siswa' => 284, 'id_dudi' => 35, 'status' => 'disetujui'], // ANISA NUR AINI -> BERKAH JAYA SAMPANG
            ['id_siswa' => 285, 'id_dudi' => 35, 'status' => 'disetujui'], // ARVITA RAMADHANI -> BERKAH JAYA SAMPANG
            ['id_siswa' => 286, 'id_dudi' => 35, 'status' => 'disetujui'], // AURA ETIKA ALDIN -> BERKAH JAYA SAMPANG
            ['id_siswa' => 287, 'id_dudi' => 35, 'status' => 'disetujui'], // BILQIS ALIFAH -> BERKAH JAYA SAMPANG
            ['id_siswa' => 288, 'id_dudi' => 40, 'status' => 'disetujui'], // CALLYSTA CALYA ALIFAH -> GALERI RUMAH KACA
            ['id_siswa' => 289, 'id_dudi' => 40, 'status' => 'disetujui'], // CHYNTIA AZZAHRA PUTRI -> GALERI RUMAH KACA
            ['id_siswa' => 290, 'id_dudi' => 40, 'status' => 'disetujui'], // DILA RAMADANI -> GALERI RUMAH KACA
            ['id_siswa' => 291, 'id_dudi' => 40, 'status' => 'disetujui'], // DWI CAHYA NUR AISYAH -> GALERI RUMAH KACA
            ['id_siswa' => 292, 'id_dudi' => 40, 'status' => 'disetujui'], // EKA RAMADHANI -> GALERI RUMAH KACA
            ['id_siswa' => 293, 'id_dudi' => 40, 'status' => 'disetujui'], // Faizah Friska Putri As-Zahra -> GALERI RUMAH KACA
            ['id_siswa' => 294, 'id_dudi' => 40, 'status' => 'disetujui'], // GAYUH PUSPA LETIZA -> GALERI RUMAH KACA
            ['id_siswa' => 295, 'id_dudi' => 40, 'status' => 'disetujui'], // INTAN NUR AINI -> GALERI RUMAH KACA
            ['id_siswa' => 296, 'id_dudi' => 40, 'status' => 'disetujui'], // ISMA KAYLA OCTAVIA ALBANI -> GALERI RUMAH KACA
            ['id_siswa' => 297, 'id_dudi' => 40, 'status' => 'disetujui'], // ISMI AFFIFAH AHMAD -> GALERI RUMAH KACA
            ['id_siswa' => 298, 'id_dudi' => 41, 'status' => 'disetujui'], // KEYSHA DINDA MARETA -> JADI BARU KROYA
            ['id_siswa' => 299, 'id_dudi' => 41, 'status' => 'disetujui'], // LISA DWI RAMADANI -> JADI BARU KROYA
            ['id_siswa' => 300, 'id_dudi' => 41, 'status' => 'disetujui'], // MEILINA AFRIANI -> JADI BARU KROYA
            ['id_siswa' => 301, 'id_dudi' => 41, 'status' => 'disetujui'], // NAIELA LEYALI AZKYA -> JADI BARU KROYA
            ['id_siswa' => 302, 'id_dudi' => 41, 'status' => 'disetujui'], // NAZWA OKTOVIANI -> JADI BARU KROYA
            ['id_siswa' => 303, 'id_dudi' => 41, 'status' => 'disetujui'], // NOVITA DEWI AHDELIA -> JADI BARU KROYA
            ['id_siswa' => 304, 'id_dudi' => 41, 'status' => 'disetujui'], // NOVITA REGINA PUTRI -> JADI BARU KROYA
            ['id_siswa' => 305, 'id_dudi' => 41, 'status' => 'disetujui'], // PURWATININGTYAS -> JADI BARU KROYA
            ['id_siswa' => 306, 'id_dudi' => 41, 'status' => 'disetujui'], // RETNO SELLA SAHITA -> JADI BARU KROYA
            ['id_siswa' => 307, 'id_dudi' => 41, 'status' => 'disetujui'], // SALSABILA KHOERUN NISA -> JADI BARU KROYA
            ['id_siswa' => 308, 'id_dudi' => 41, 'status' => 'disetujui'], // SHELLY AZKA SEKAR KAMARDIKA -> JADI BARU KROYA
            ['id_siswa' => 309, 'id_dudi' => 41, 'status' => 'disetujui'], // SINDI PUSPITASARI -> JADI BARU KROYA
            ['id_siswa' => 310, 'id_dudi' => 42, 'status' => 'disetujui'], // WULAN SHYAFIFUJI MUNAWAROH -> JADI BARU SUMPIUH
            ['id_siswa' => 311, 'id_dudi' => 42, 'status' => 'disetujui'], // YOSIKA LUTFIANA APRELA -> JADI BARU SUMPIUH
            ['id_siswa' => 312, 'id_dudi' => 42, 'status' => 'disetujui'], // ZAKIYATUL FAAKHIROH -> JADI BARU SUMPIUH
            ['id_siswa' => 313, 'id_dudi' => 42, 'status' => 'disetujui'], // ALYA ALSA ROHALI -> JADI BARU SUMPIUH
            ['id_siswa' => 314, 'id_dudi' => 42, 'status' => 'disetujui'], // ALYA ENDAH PUTRI SUDIRO -> JADI BARU SUMPIUH
            ['id_siswa' => 315, 'id_dudi' => 42, 'status' => 'disetujui'], // APDIAN PUTRI WINARSIH -> JADI BARU SUMPIUH
            ['id_siswa' => 316, 'id_dudi' => 38, 'status' => 'disetujui'], // APRILIA BUNGA LESTARI -> KATO KROYA
            ['id_siswa' => 317, 'id_dudi' => 38, 'status' => 'disetujui'], // DIAN AYU LESTARI -> KATO KROYA
            ['id_siswa' => 318, 'id_dudi' => 38, 'status' => 'disetujui'], // Dina Wahidatun Hikmah Afrilia -> KATO KROYA
            ['id_siswa' => 319, 'id_dudi' => 38, 'status' => 'disetujui'], // DWI RAHMA LUTHFITA -> KATO KROYA
            ['id_siswa' => 320, 'id_dudi' => 38, 'status' => 'disetujui'], // ERIKA NOVATUL AFIFAH -> KATO KROYA
            ['id_siswa' => 321, 'id_dudi' => 38, 'status' => 'disetujui'], // EVI APRILIANI -> KATO KROYA
            ['id_siswa' => 322, 'id_dudi' => 38, 'status' => 'disetujui'], // INAYA TUSSOLIHAH -> KATO KROYA
            ['id_siswa' => 323, 'id_dudi' => 38, 'status' => 'disetujui'], // KUUNII MARDLIYAH -> KATO KROYA
            ['id_siswa' => 324, 'id_dudi' => 39, 'status' => 'disetujui'], // LULU NOVITA SARI -> RITA CILACAP
            ['id_siswa' => 325, 'id_dudi' => 39, 'status' => 'disetujui'], // MARCELLA CHRYSTIN STEFFANY -> RITA CILACAP
            ['id_siswa' => 326, 'id_dudi' => 39, 'status' => 'disetujui'], // MELIANA RIZKA AZAHRA -> RITA CILACAP
            ['id_siswa' => 327, 'id_dudi' => 39, 'status' => 'disetujui'], // Nabila Aprilliani -> RITA CILACAP
            ['id_siswa' => 328, 'id_dudi' => 39, 'status' => 'disetujui'], // NAIYA RAHMADHANI -> RITA CILACAP
            ['id_siswa' => 329, 'id_dudi' => 39, 'status' => 'disetujui'], // NASYA AULIA FAUZIAH -> RITA CILACAP
            ['id_siswa' => 330, 'id_dudi' => 36, 'status' => 'disetujui'], // NOVIA RACHMAWATI -> RITA SOKARAJA
            ['id_siswa' => 331, 'id_dudi' => 36, 'status' => 'disetujui'], // NUR FAZURA BALGIS -> RITA SOKARAJA
            ['id_siswa' => 332, 'id_dudi' => 36, 'status' => 'disetujui'], // PUTRI AULIA PRISKA -> RITA SOKARAJA
            ['id_siswa' => 333, 'id_dudi' => 36, 'status' => 'disetujui'], // PUTRI CORNELIA -> RITA SOKARAJA
            ['id_siswa' => 334, 'id_dudi' => 36, 'status' => 'disetujui'], // RIFA FEBRIYANI -> RITA SOKARAJA
            ['id_siswa' => 335, 'id_dudi' => 36, 'status' => 'disetujui'], // RIZKY FEBRIANI -> RITA SOKARAJA
            ['id_siswa' => 336, 'id_dudi' => 36, 'status' => 'disetujui'], // ROSALINA NUR ARIFIAN -> RITA SOKARAJA
            ['id_siswa' => 337, 'id_dudi' => 36, 'status' => 'disetujui'], // SALSA SOFWATUL FAZRIYAH -> RITA SOKARAJA
            ['id_siswa' => 338, 'id_dudi' => 36, 'status' => 'disetujui'], // SARAH AMELIA SARI -> RITA SOKARAJA
            ['id_siswa' => 339, 'id_dudi' => 36, 'status' => 'disetujui'], // SASKIA LAILATUL SALMA -> RITA SOKARAJA
            ['id_siswa' => 340, 'id_dudi' => 37, 'status' => 'disetujui'], // SASKIA RISKI AMALIA -> TEGUH PUTRA MANDIRI PURWOKERTO
            ['id_siswa' => 341, 'id_dudi' => 37, 'status' => 'disetujui'], // SHANIA HARLIYANI -> TEGUH PUTRA MANDIRI PURWOKERTO
            ['id_siswa' => 342, 'id_dudi' => 37, 'status' => 'disetujui'], // Sherin Alifia Istiqomah -> TEGUH PUTRA MANDIRI PURWOKERTO
            ['id_siswa' => 343, 'id_dudi' => 37, 'status' => 'disetujui'], // SOVIE SEPTIANI PUTRI -> TEGUH PUTRA MANDIRI PURWOKERTO
            ['id_siswa' => 344, 'id_dudi' => 37, 'status' => 'disetujui'], // SYIFA MAHARANI -> TEGUH PUTRA MANDIRI PURWOKERTO
            ['id_siswa' => 345, 'id_dudi' => 37, 'status' => 'disetujui'], // VICA NIA NOFIANA -> TEGUH PUTRA MANDIRI PURWOKERTO
            ['id_siswa' => 346, 'id_dudi' => 37, 'status' => 'disetujui'], // YASMINE AULIA ZAHRA -> TEGUH PUTRA MANDIRI PURWOKERTO
            ['id_siswa' => 347, 'id_dudi' => 64, 'status' => 'disetujui'], // AINY FIANA PUTRI -> FANKY COMPUTER
            ['id_siswa' => 348, 'id_dudi' => 56, 'status' => 'disetujui'], // AKBAR SEPTIAN PRATAMA -> PT.INDO TELEMEDIA SOLUSI REGIONAL CILACAP
            ['id_siswa' => 349, 'id_dudi' => 61, 'status' => 'disetujui'], // AMANAH YOGI PRATAMA -> GUMINTANG BERKAH RAHAYU
            ['id_siswa' => 350, 'id_dudi' => 68, 'status' => 'disetujui'], // ANDIKA SYAH PUTRA -> RADJA CCTV
            ['id_siswa' => 351, 'id_dudi' => 55, 'status' => 'disetujui'], // AQILAH ZAHIR HANANIRA -> PT SAHABAT CORP INDONESIA
            ['id_siswa' => 352, 'id_dudi' => 64, 'status' => 'disetujui'], // ARIFATU ZAHRA -> FANKY COMPUTER
            ['id_siswa' => 353, 'id_dudi' => 57, 'status' => 'disetujui'], // ASTY ANANTA -> VIRACOMP
            ['id_siswa' => 354, 'id_dudi' => 68, 'status' => 'disetujui'], // AZIZAH SYACHMIRA PUTRI -> RADJA CCTV
            ['id_siswa' => 355, 'id_dudi' => 68, 'status' => 'disetujui'], // DAFFA ALDHIKA MIKOLA -> RADJA CCTV
            ['id_siswa' => 356, 'id_dudi' => 53, 'status' => 'disetujui'], // DESTI DWI LESTARI -> ARUNA ARUMI KOMPUTER
            ['id_siswa' => 357, 'id_dudi' => 62, 'status' => 'disetujui'], // DHIVA FELIANA AYUNINGTYAS -> MARKAS KOMPUTER
            ['id_siswa' => 358, 'id_dudi' => 56, 'status' => 'disetujui'], // DZAAKA DHIANDRA PRADHITTYA -> PT.INDO TELEMEDIA SOLUSI REGIONAL CILACAP
            ['id_siswa' => 359, 'id_dudi' => 68, 'status' => 'disetujui'], // FAIZAL RIDHO PRATAMA -> RADJA CCTV
            ['id_siswa' => 360, 'id_dudi' => 67, 'status' => 'disetujui'], // FAJAR NDARU BEKTI -> FAST KOMPUTER
            ['id_siswa' => 361, 'id_dudi' => 62, 'status' => 'disetujui'], // FALIKHAH AZALIA RAMADHANI -> MARKAS KOMPUTER
            ['id_siswa' => 362, 'id_dudi' => 54, 'status' => 'disetujui'], // FIRA DWI ELMIANA -> DIGITAL WORLD COMPUTER
            ['id_siswa' => 363, 'id_dudi' => 58, 'status' => 'disetujui'], // HESTIANA PUTRI NABILA -> BRAYAN COMPUTER
            ['id_siswa' => 364, 'id_dudi' => 53, 'status' => 'disetujui'], // JULIAN YUSUF AKBAR -> ARUNA ARUMI KOMPUTER
            ['id_siswa' => 365, 'id_dudi' => 53, 'status' => 'disetujui'], // KARISMA KHUSWATUN CHASANAH -> ARUNA ARUMI KOMPUTER
            ['id_siswa' => 366, 'id_dudi' => 51, 'status' => 'disetujui'], // KEZHA NURJANNAH -> ESTALL COM
            ['id_siswa' => 367, 'id_dudi' => 52, 'status' => 'disetujui'], // KHAMDUN MAMLUKI -> QUATRO JAYA KOMPUTER
            ['id_siswa' => 368, 'id_dudi' => 60, 'status' => 'disetujui'], // LU\'LUA PUTRI AGHNIYYA -> GDS KOMPUTER
            ['id_siswa' => 369, 'id_dudi' => 53, 'status' => 'disetujui'], // LUTFIA NUR HIKMAH -> ARUNA ARUMI KOMPUTER
            ['id_siswa' => 370, 'id_dudi' => 64, 'status' => 'disetujui'], // MEDINA FAHARANI PURWANTO -> FANKY COMPUTER
            ['id_siswa' => 371, 'id_dudi' => 61, 'status' => 'disetujui'], // MEI DWI WULANDARI -> GUMINTANG BERKAH RAHAYU
            ['id_siswa' => 372, 'id_dudi' => 68, 'status' => 'disetujui'], // MEILINA AYU WARSENI -> RADJA CCTV
            ['id_siswa' => 373, 'id_dudi' => 48, 'status' => 'disetujui'], // MUHAMAD JAMMIL FIRDAUS -> N NET
            ['id_siswa' => 374, 'id_dudi' => 52, 'status' => 'disetujui'], // NGUSMAN ISA MAHENDRA -> QUATRO JAYA KOMPUTER
            ['id_siswa' => 375, 'id_dudi' => 56, 'status' => 'disetujui'], // RADITYA AKBAR SAPUTRA -> PT.INDO TELEMEDIA SOLUSI REGIONAL CILACAP
            ['id_siswa' => 376, 'id_dudi' => 55, 'status' => 'disetujui'], // RIZKA KHUMAIROTUZZAKIYA -> PT SAHABAT CORP INDONESIA
            ['id_siswa' => 377, 'id_dudi' => 56, 'status' => 'disetujui'], // SANDI NUR FADHILAH -> PT.INDO TELEMEDIA SOLUSI REGIONAL CILACAP
            ['id_siswa' => 378, 'id_dudi' => 63, 'status' => 'disetujui'], // TIARA AJENG PRATIWI -> NEW GENERATION NETWORK
            ['id_siswa' => 379, 'id_dudi' => 58, 'status' => 'disetujui'], // VELIKA HEFA SASHENKA -> BRAYAN COMPUTER
            ['id_siswa' => 380, 'id_dudi' => 67, 'status' => 'disetujui'], // WAHDATUL HUSNA AULIA SYIHAB -> FAST KOMPUTER
            ['id_siswa' => 381, 'id_dudi' => 66, 'status' => 'disetujui'], // WANDA PUTRI PRAMUDITA -> BASS COMP CILACAP
            ['id_siswa' => 382, 'id_dudi' => 48, 'status' => 'disetujui'], // WILDAN ASHARI -> N NET
            ['id_siswa' => 383, 'id_dudi' => 59, 'status' => 'disetujui'], // WINDA TRI HAPSARI -> CYBER COMPUTER
            ['id_siswa' => 384, 'id_dudi' => 67, 'status' => 'disetujui'], // AFRILIANA NURUL KHASANAH -> FAST KOMPUTER
            ['id_siswa' => 385, 'id_dudi' => 65, 'status' => 'disetujui'], // AJENG DWI WULANDARI -> SB KOMPUTER
            ['id_siswa' => 386, 'id_dudi' => 54, 'status' => 'disetujui'], // ALIA WIDIASTUTI -> DIGITAL WORLD COMPUTER
            ['id_siswa' => 387, 'id_dudi' => 49, 'status' => 'disetujui'], // ARIFIN ILHAM -> WIFIAN SOLUTION KROYA
            ['id_siswa' => 388, 'id_dudi' => 44, 'status' => 'disetujui'], // AUREL FITRI NURUL AFIFAH -> INDIANA KOMPUTER
            ['id_siswa' => 389, 'id_dudi' => 59, 'status' => 'disetujui'], // AYU APRILIA RAHMAWATI -> CYBER COMPUTER
            ['id_siswa' => 390, 'id_dudi' => 55, 'status' => 'disetujui'], // BILQIIS TRIO BAIHAQI SAPUTRA -> PT SAHABAT CORP INDONESIA
            ['id_siswa' => 391, 'id_dudi' => 60, 'status' => 'disetujui'], // FADILLA ADISTYA -> GDS KOMPUTER
            ['id_siswa' => 392, 'id_dudi' => 55, 'status' => 'disetujui'], // FALIH TIBYAN -> PT SAHABAT CORP INDONESIA
            ['id_siswa' => 393, 'id_dudi' => 45, 'status' => 'disetujui'], // FERIKO YUSUF RAHARDI -> MAJU COMPUTER
            ['id_siswa' => 394, 'id_dudi' => 65, 'status' => 'disetujui'], // FERLITA MAYASARI -> SB KOMPUTER
            ['id_siswa' => 395, 'id_dudi' => 59, 'status' => 'disetujui'], // MAYZENA JULIYANTI -> CYBER COMPUTER
            ['id_siswa' => 396, 'id_dudi' => 46, 'status' => 'disetujui'], // MIFTAH ADI SAPUTRA -> PT PUSKOMEDIA INDONESIA KREATIF
            ['id_siswa' => 397, 'id_dudi' => 60, 'status' => 'disetujui'], // MIKA APRILIANI -> GDS KOMPUTER
            ['id_siswa' => 398, 'id_dudi' => 51, 'status' => 'disetujui'], // MUHAMAD CANDRA WIJAYA -> ESTALL COM
            ['id_siswa' => 399, 'id_dudi' => 58, 'status' => 'disetujui'], // NAJWA DWI ALIKA -> BRAYAN COMPUTER
            ['id_siswa' => 400, 'id_dudi' => 55, 'status' => 'disetujui'], // NAUFAL HILMI TSAQIB -> PT SAHABAT CORP INDONESIA
            ['id_siswa' => 401, 'id_dudi' => 54, 'status' => 'disetujui'], // NINDI NUR ASYIFA -> DIGITAL WORLD COMPUTER
            ['id_siswa' => 402, 'id_dudi' => 49, 'status' => 'disetujui'], // PRADITYA WIBOWO SAPUTRA -> WIFIAN SOLUTION KROYA
            ['id_siswa' => 403, 'id_dudi' => 47, 'status' => 'disetujui'], // PRASA KAFABILLAH -> PT. SEKAWAN GLOBAL KOMUNIKA
            ['id_siswa' => 404, 'id_dudi' => 50, 'status' => 'disetujui'], // PRISCA REVITA RAMADHANI -> TONER COM
            ['id_siswa' => 405, 'id_dudi' => 46, 'status' => 'disetujui'], // RAFI NUR APRIYANTO -> PT PUSKOMEDIA INDONESIA KREATIF
            ['id_siswa' => 406, 'id_dudi' => 45, 'status' => 'disetujui'], // RAFKA KIRANA -> MAJU COMPUTER
            ['id_siswa' => 407, 'id_dudi' => 58, 'status' => 'disetujui'], // RAHMA GRACEA MUTAKAMILLAH -> BRAYAN COMPUTER
            ['id_siswa' => 408, 'id_dudi' => 43, 'status' => 'disetujui'], // SHELA AMALIA SAHRA -> CITRA KOMPUTER KESUGIHAN
            ['id_siswa' => 409, 'id_dudi' => 45, 'status' => 'disetujui'], // SYAFIQ DWIKY MAULANA -> MAJU COMPUTER
            ['id_siswa' => 410, 'id_dudi' => 46, 'status' => 'disetujui'], // SYIFA SALSABILA -> PT PUSKOMEDIA INDONESIA KREATIF
            ['id_siswa' => 411, 'id_dudi' => 46, 'status' => 'disetujui'], // TALITA AGHNIA ULFIA -> PT PUSKOMEDIA INDONESIA KREATIF
            ['id_siswa' => 412, 'id_dudi' => 54, 'status' => 'disetujui'], // TIARA NUR AIDA -> DIGITAL WORLD COMPUTER
            ['id_siswa' => 413, 'id_dudi' => 50, 'status' => 'disetujui'], // TIFANI LETISIA PUTRI -> TONER COM
            ['id_siswa' => 414, 'id_dudi' => 44, 'status' => 'disetujui'], // UNZILA HASRI ALFAJRI -> INDIANA KOMPUTER
            ['id_siswa' => 415, 'id_dudi' => 43, 'status' => 'disetujui'], // VEREN RIZA ANIANSYAH -> CITRA KOMPUTER KESUGIHAN
            ['id_siswa' => 416, 'id_dudi' => 63, 'status' => 'disetujui'], // VIKA AULLIA SAFITRI -> NEW GENERATION NETWORK
            ['id_siswa' => 417, 'id_dudi' => 64, 'status' => 'disetujui'], // WULIDA ANINDITA -> FANKY COMPUTER
            ['id_siswa' => 418, 'id_dudi' => 51, 'status' => 'disetujui'], // ZAKI KADAVI -> ESTALL COM
            ['id_siswa' => 419, 'id_dudi' => 60, 'status' => 'disetujui'], // ZHAKIRA INDAH SEPTIANA -> GDS KOMPUTER
            ['id_siswa' => 420, 'id_dudi' => 57, 'status' => 'disetujui'], // ADAM SUKRON MA\'MUN -> VIRACOMP
            ['id_siswa' => 421, 'id_dudi' => 63, 'status' => 'disetujui'], // AKHADY WIRA SATRIAJI AL GHOZALI -> NEW GENERATION NETWORK
            ['id_siswa' => 422, 'id_dudi' => 63, 'status' => 'disetujui'], // ALAM MUHAMMAD RIZKY -> NEW GENERATION NETWORK
            ['id_siswa' => 423, 'id_dudi' => 55, 'status' => 'disetujui'], // ALIFIA DANNIS AZAHRA -> PT SAHABAT CORP INDONESIA
            ['id_siswa' => 424, 'id_dudi' => 67, 'status' => 'disetujui'], // ANGGI DEVI LESTARI -> FAST KOMPUTER
            ['id_siswa' => 425, 'id_dudi' => 65, 'status' => 'disetujui'], // ARJUN AIDAM HAFID -> SB KOMPUTER
            ['id_siswa' => 426, 'id_dudi' => 62, 'status' => 'disetujui'], // DANDI NANDA SAPUTRA -> MARKAS KOMPUTER
            ['id_siswa' => 427, 'id_dudi' => 57, 'status' => 'disetujui'], // DINA RESTI APRILIA -> VIRACOMP
            ['id_siswa' => 428, 'id_dudi' => 66, 'status' => 'disetujui'], // FAIQ IKHSAN SAJIDAN -> BASS COMP CILACAP
            ['id_siswa' => 429, 'id_dudi' => 48, 'status' => 'disetujui'], // HENNY NOVIA -> N NET
            ['id_siswa' => 430, 'id_dudi' => 62, 'status' => 'disetujui'], // KEVIN ANDRIAN MAULANA -> MARKAS KOMPUTER
            ['id_siswa' => 431, 'id_dudi' => 48, 'status' => 'disetujui'], // KHARISMA APRODITHA PUTRI WIDYOWATI -> N NET
            ['id_siswa' => 432, 'id_dudi' => 57, 'status' => 'disetujui'], // KINTAN ANGGRAENI -> VIRACOMP
            ['id_siswa' => 433, 'id_dudi' => 57, 'status' => 'disetujui'], // LAITA AZALEA -> VIRACOMP
            ['id_siswa' => 434, 'id_dudi' => 59, 'status' => 'disetujui'], // MALINDA EKA RAMADHANI -> CYBER COMPUTER
            ['id_siswa' => 435, 'id_dudi' => 63, 'status' => 'disetujui'], // MARIYAN -> NEW GENERATION NETWORK
            ['id_siswa' => 436, 'id_dudi' => 65, 'status' => 'disetujui'], // MELLA FARDANI -> SB KOMPUTER
            ['id_siswa' => 437, 'id_dudi' => 62, 'status' => 'disetujui'], // MUHAMMAD ARYA HAIDAR -> MARKAS KOMPUTER
            ['id_siswa' => 438, 'id_dudi' => 65, 'status' => 'disetujui'], // MUHAMMAD DIKI DARMAWAN -> SB KOMPUTER
            ['id_siswa' => 439, 'id_dudi' => 47, 'status' => 'disetujui'], // NADYA ARIESYA -> PT. SEKAWAN GLOBAL KOMUNIKA
            ['id_siswa' => 440, 'id_dudi' => 61, 'status' => 'disetujui'], // NAFRAS ANGGA PERMANA -> GUMINTANG BERKAH RAHAYU
            ['id_siswa' => 441, 'id_dudi' => 66, 'status' => 'disetujui'], // NAILA ISTIRO\'AH -> BASS COMP CILACAP
            ['id_siswa' => 442, 'id_dudi' => 61, 'status' => 'disetujui'], // NANDA NUR CHASANAH -> GUMINTANG BERKAH RAHAYU
            ['id_siswa' => 443, 'id_dudi' => 66, 'status' => 'disetujui'], // NAVA AULIA RAHMAWATI -> BASS COMP CILACAP
            ['id_siswa' => 444, 'id_dudi' => 55, 'status' => 'disetujui'], // NAZWA AL KHOERUNNISA -> PT SAHABAT CORP INDONESIA
            ['id_siswa' => 445, 'id_dudi' => 53, 'status' => 'disetujui'], // NOVIANA CAHYA ARIZKA -> ARUNA ARUMI KOMPUTER
            ['id_siswa' => 446, 'id_dudi' => 61, 'status' => 'disetujui'], // QORI ZAHRAN WILLYANTO -> GUMINTANG BERKAH RAHAYU
            ['id_siswa' => 447, 'id_dudi' => 49, 'status' => 'disetujui'], // RADHITIYA LEVI WIJAYA -> WIFIAN SOLUTION KROYA
            ['id_siswa' => 448, 'id_dudi' => 44, 'status' => 'disetujui'], // RISKA OKTAFIANA -> INDIANA KOMPUTER
            ['id_siswa' => 449, 'id_dudi' => 59, 'status' => 'disetujui'], // SAKILA CAHYA PUTRI -> CYBER COMPUTER
            ['id_siswa' => 450, 'id_dudi' => 55, 'status' => 'disetujui'], // SHERLY ENJELINA PUTRI -> PT SAHABAT CORP INDONESIA
            ['id_siswa' => 451, 'id_dudi' => 44, 'status' => 'disetujui'], // SHEYSA PUTRI -> INDIANA KOMPUTER
            ['id_siswa' => 452, 'id_dudi' => 58, 'status' => 'disetujui'], // SIFA SALSABILA -> BRAYAN COMPUTER
            ['id_siswa' => 453, 'id_dudi' => 51, 'status' => 'disetujui'], // SRI SULISTIANINGSIH -> ESTALL COM
        ];

        pendaftaranModel::insert($data);
    }
}
