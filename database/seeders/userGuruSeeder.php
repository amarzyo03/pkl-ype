<?php

namespace Database\Seeders;

use App\Models\userModel;
use Illuminate\Database\Seeder;

class userGuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        userModel::insert([
            ['id' => '1', 'id_user' => 1, 'username' => 'mikaela', 'password' => bcrypt('mikaela'), 'role' => 'admin', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '2', 'id_user' => 2, 'username' => 'martiti-roniasih', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '3', 'id_user' => 3, 'username' => 'novianti-nutriani', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '4', 'id_user' => 4, 'username' => 'neti-yulianti', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '5', 'id_user' => 5, 'username' => 'panata-testi', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '6', 'id_user' => 6, 'username' => 'nurcahyani-putri', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '7', 'id_user' => 7, 'username' => 'yuni-afidah', 'password' => bcrypt('password'), 'role' => 'admin', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '8', 'id_user' => 8, 'username' => 'sri-mulyani', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '9', 'id_user' => 9, 'username' => 'gentur-hanif', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '10', 'id_user' => 10, 'username' => 'widyaningrum', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '11', 'id_user' => 11, 'username' => 'elly-kusuma', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '12', 'id_user' => 12, 'username' => 'fauzi-alfadlili', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '13', 'id_user' => 13, 'username' => 'shelly-nur', 'password' => bcrypt('password'), 'role' => 'admin', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '14', 'id_user' => 14, 'username' => 'rudi-prida', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '15', 'id_user' => 15, 'username' => 'wening-trisna', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '16', 'id_user' => 16, 'username' => 'syahdudin', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '17', 'id_user' => 17, 'username' => 'odhi-rochman', 'password' => bcrypt('password'), 'role' => 'admin', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '18', 'id_user' => 18, 'username' => 'fajar', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '19', 'id_user' => 19, 'username' => 'faizal-amri', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '20', 'id_user' => 20, 'username' => 'aji-prasetya', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '21', 'id_user' => 21, 'username' => 'riza-desi', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '22', 'id_user' => 22, 'username' => 'anton-hermawan', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '23', 'id_user' => 23, 'username' => 'primery-chita', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '24', 'id_user' => 24, 'username' => 'fidi-setiawan', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '25', 'id_user' => 25, 'username' => 'karsih', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '26', 'id_user' => 26, 'username' => 'yazid-afifudin', 'password' => bcrypt('password'), 'role' => 'admin', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '27', 'id_user' => 27, 'username' => 'nugroho-brianto', 'password' => bcrypt('password'), 'role' => 'admin', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '28', 'id_user' => 28, 'username' => 'ayu-wiji', 'password' => bcrypt('password'), 'role' => 'admin', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '29', 'id_user' => 29, 'username' => 'miftakhurrohman', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '30', 'id_user' => 30, 'username' => 'hiri-joko', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '31', 'id_user' => 31, 'username' => 'fuad-surakhman', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '32', 'id_user' => 32, 'username' => 'aji-munandar', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '33', 'id_user' => 33, 'username' => 'ani-setianingsih', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '34', 'id_user' => 34, 'username' => 'refi-idha', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '35', 'id_user' => 35, 'username' => 'adis-marbatri', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '36', 'id_user' => 36, 'username' => 'zainul-muttaqin', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '37', 'id_user' => 37, 'username' => 'novita-setyanti', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '38', 'id_user' => 38, 'username' => 'annisa-ika', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '39', 'id_user' => 39, 'username' => 'tifani-arum', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '40', 'id_user' => 40, 'username' => 'suhartono', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '41', 'id_user' => 41, 'username' => 'lutfy-reza', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '42', 'id_user' => 42, 'username' => 'annisa-putri', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '43', 'id_user' => 43, 'username' => 'arum-wijayanti', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '44', 'id_user' => 44, 'username' => 'silfi-pratiwi', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '45', 'id_user' => 45, 'username' => 'sugeng-tri', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '46', 'id_user' => 46, 'username' => 'atika-rohmawati', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '47', 'id_user' => 47, 'username' => 'maruf-egie', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '48', 'id_user' => 48, 'username' => 'nurmalita-muflihah', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '49', 'id_user' => 49, 'username' => 'dwi-angesti', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '50', 'id_user' => 50, 'username' => 'ahsanul-huluq', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '51', 'id_user' => 51, 'username' => 'ahmad-ihsan', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '52', 'id_user' => 52, 'username' => 'atib-nurul', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '53', 'id_user' => 53, 'username' => 'sugito', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '54', 'id_user' => 54, 'username' => 'anggraeni-kartika', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '55', 'id_user' => 55, 'username' => 'ilham-firdaus', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '56', 'id_user' => 56, 'username' => 'syifa-labibah', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '57', 'id_user' => 57, 'username' => 'suharni', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '58', 'id_user' => 58, 'username' => 'ngadiman', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '59', 'id_user' => 59, 'username' => 'tejamurti', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '60', 'id_user' => 60, 'username' => 'andi-prayitno', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '61', 'id_user' => 61, 'username' => 'mustofa-sugito', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => '62', 'id_user' => 62, 'username' => 'novam-mufti', 'password' => bcrypt('password'), 'role' => 'guru', 'status' => 'active', 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
        ]);
    }
}
