<?php

namespace Database\Seeders;

use App\Models\Potential;
use App\Models\User;
use App\Models\VillageProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@anjun.desa.id'], ['name' => 'Administrator Desa Anjun', 'password' => Hash::make('password')]);
        VillageProfile::firstOrCreate([], [
            'village_name' => 'Desa Anjun', 'district' => 'Plered', 'regency' => 'Purwakarta',
            'email' => 'desaanjun00@gmail.com', 'website' => 'https://anjun@desa.id',
            'head_name' => 'Engkos Kosasih, S.IP',
            'welcome_title' => 'Wilujeng Sumping di Desa Anjun',
            'welcome_text' => 'Selamat datang di website resmi Pemerintah Desa Anjun. Media informasi, komunikasi, dan pelayanan publik bagi masyarakat.',
            'history' => 'Desa Anjun merupakan salah satu desa di Kecamatan Plered, Kabupaten Purwakarta, dengan luas wilayah sekitar 97 hektare. Nama Anjun menurut salah satu versi berasal dari kata Panjunan, yaitu tempat pembuatan buyung atau wadah air dari tanah liat. Kerajinan tanah liat masih menjadi bagian penting dari identitas dan sumber penghidupan masyarakat Desa Anjun. Desa Anjun terbentuk pada tahun 1977 melalui pemekaran wilayah Desa Plered dan Desa Liunggunung.',
            'vision' => 'Gotong Royong Membangun Desa Yang Jujur, Adil, Makmur Sejahtera Menuju Perubahan Dan Kemandirian.',
            'mission' => "Mewujudkan pemerintahan desa yang jujur dan berwibawa.\nMengedepankan kejujuran dan musyawarah mufakat.\nMeningkatkan profesionalitas perangkat desa.\nMewujudkan sarana dan prasarana yang memadai.\nMewujudkan perekonomian dan kesejahteraan masyarakat.\nMeningkatkan pelayanan masyarakat.\nMeningkatkan kehidupan keagamaan dan kebudayaan.",
            'population_total' => 4816, 'population_male' => 2451, 'population_female' => 2365, 'area_hectares' => 97,
            'sotk_text' => 'Struktur Organisasi dan Tata Kerja (SOTK) perlu diperbarui menggunakan data resmi terbaru dari Pemerintah Desa Anjun.'
        ]);
        $items = [
            ['title'=>'Kerajinan Gerabah dan Keramik','slug'=>'kerajinan-gerabah-keramik','category'=>'Kerajinan','summary'=>'Warisan keterampilan tanah liat yang menjadi identitas Desa Anjun.','description'=>'Desa Anjun dikenal dengan tradisi kerajinan berbahan tanah liat. Informasi mengenai pengrajin, proses produksi, dan sentra kerajinan perlu dilengkapi melalui dokumentasi dan konfirmasi pemerintah desa.','location'=>'Desa Anjun, Kecamatan Plered','is_featured'=>true,'is_published'=>true],
            ['title'=>'Taman Pelangi','slug'=>'taman-pelangi','category'=>'Wisata','summary'=>'Potensi ruang rekreasi yang dapat diperkenalkan melalui website desa.','description'=>'Informasi mengenai lokasi, pengelola, fasilitas, jam kunjungan, dan status operasional Taman Pelangi perlu dikonfirmasi kepada pemerintah desa sebelum dipublikasikan.','location'=>'Konfirmasi lokasi kepada pemerintah desa','is_featured'=>true,'is_published'=>true],
            ['title'=>'Gunung Cupu','slug'=>'gunung-cupu','category'=>'Wisata dan Alam','summary'=>'Potensi kawasan sekitar yang dapat menjadi informasi wisata wilayah.','description'=>'Dokumentasi dan informasi Gunung Cupu perlu dikonfirmasi agar batas wilayah, akses, serta pengelolaannya dijelaskan secara tepat.','location'=>'Konfirmasi wilayah dan akses','is_featured'=>true,'is_published'=>true],
        ];
        foreach ($items as $item) Potential::firstOrCreate(['slug'=>$item['slug']], $item);
    }
}
