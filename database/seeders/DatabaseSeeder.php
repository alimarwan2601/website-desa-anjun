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
        User::updateOrCreate(
            ['email' => 'admin@anjun.desa.id'],
            [
                'name' => 'Administrator Desa Anjun',
                'password' => Hash::make('password'),
            ]
        );

        VillageProfile::updateOrCreate(
            ['village_name' => 'Desa Anjun'],
            [
                'district' => 'Plered',
                'regency' => 'Purwakarta',
                'email' => 'desaanjun00@gmail.com',
                'website' => 'https://anjun.desa.id',
                'head_name' => 'Engkos Kosasih, S.IP',
                'welcome_title' => 'Wilujeng Sumping di Desa Anjun',
                'welcome_text' => "Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\nSelamat datang di Website Resmi Pemerintah Desa Anjun. Website ini hadir sebagai sarana informasi, komunikasi, dan pelayanan publik bagi masyarakat. Kami berkomitmen mewujudkan pemerintahan desa yang transparan, profesional, dan responsif dalam memberikan pelayanan terbaik.\n\nMari bersama-sama membangun Desa Anjun yang maju, mandiri, dan sejahtera.",
                'history' => "Desa Anjun adalah salah satu desa di Kecamatan Plered, Kabupaten Purwakarta dengan luas wilayah sekitar 97 Ha. Kata \"Anjun\" menurut sebagian ahli sejarah berasal dari kata \"Panjunan\" yang berarti tempat membuat \"Buyung\" (wadah air dari tanah liat), atau dikaitkan dengan seorang Pangeran asal Cirebon yang mengajarkan Islam sekaligus keahlian kerajinan tanah liat kepada pengikutnya.\n\nDesa Anjun resmi terbentuk pada tahun 1977 akibat pesatnya pertumbuhan penduduk di sekitar Pasar Plered dan sentra industri keramik Kampung Anjun. Wilayahnya merupakan hasil pemekaran dari Desa Liunggunung di sebelah utara dan Desa Plered di sebelah selatan.",
                'vision' => 'Gotong Royong Membangun Desa Yang Jujur, Adil, Makmur Sejahtera Menuju Perubahan Dan Kemandirian.',
                'mission' => "Mewujudkan Pemerintahan Desa yang jujur dan berwibawa dengan pengambilan keputusan yang cepat dan tepat.\nMengedepankan kejujuran dan musyawarah mufakat dalam kehidupan sehari-hari baik dengan pemerintahan maupun dengan masyarakat Desa.\nMeningkatkan profesionalitas dan mengaktifkan seluruh perangkat Desa.\nMewujudkan sarana dan prasarana Desa yang memadai.\nMewujudkan Perekonomian dan kesejahteraan masyarakat Desa.\nMeningkatkan Pelayanan masyarakat Desa secara maksimal.\nMeningkatkan Kehidupan Desa yang dinamis dalam segi keagamaan dan kebudayaan.",
                'population_total' => 4816,
                'population_male' => 2451,
                'population_female' => 2365,
                'area_hectares' => 97,
                'sotk_text' => 'Struktur Organisasi dan Tata Kerja (SOTK) perangkat desa aktif sedang dalam proses pembaruan berdasarkan dokumen resmi terbaru Pemerintah Desa Anjun.',
            ]
        );

        $items = [
            [
                'title' => 'Kerajinan Gerabah dan Keramik',
                'slug' => 'kerajinan-gerabah-keramik',
                'category' => 'Kerajinan',
                'summary' => 'Warisan keterampilan tanah liat yang menjadi identitas dan penggerak ekonomi warga Desa Anjun.',
                'description' => "Desa Anjun sejak lama dikenal sebagai bagian dari sentra kerajinan berbahan tanah liat di Kecamatan Plered. Tradisi membuat wadah air (buyung), gerabah, hingga keramik hias menjadi sumber penghidupan utama sebagian besar masyarakat desa.\n\nInformasi lebih rinci mengenai daftar sentra pengrajin, proses produksi, serta kontak pemasaran lokal akan terus dilengkapi bersama Pemerintah Desa Anjun.",
                'location' => 'Desa Anjun, Kecamatan Plered',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'title' => 'Taman Pelangi',
                'slug' => 'taman-pelangi',
                'category' => 'Wisata',
                'summary' => 'Potensi ruang rekreasi lokal yang dapat diperkenalkan melalui website resmi desa.',
                'description' => "Taman Pelangi merupakan salah satu potensi wisata dan ruang rekreasi di wilayah Desa Anjun yang berpeluang mendukung pertumbuhan sektor ekonomi kreatif warga.\n\nDetail mengenai lokasi spesifik, pengelola, fasilitas, jam operasional, dan dokumentasi terbaru sedang dikonfirmasi bersama pemerintah desa.",
                'location' => 'Desa Anjun, Kecamatan Plered',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'title' => 'Jalur Wisata Gunung Cupu',
                'slug' => 'gunung-cupu',
                'category' => 'Wisata dan Alam',
                'summary' => 'Letak strategis Desa Anjun sebagai jalur utama penghubung Plered–Sukatani menuju kawasan Gunung Cupu.',
                'description' => "Letak geografis Desa Anjun sangat strategis karena dilalui jalur jalan kabupaten yang menghubungkan Kecamatan Plered dan Kecamatan Sukatani sekaligus menjadi akses utama menuju kawasan wisata alam Gunung Cupu.\n\nPosisi ini membuka peluang besar bagi pengembangan usaha perdagangan dan pariwisata masyarakat sekitar.",
                'location' => 'Jalur Plered – Sukatani, Desa Anjun',
                'is_featured' => true,
                'is_published' => true,
            ],
        ];

        foreach ($items as $item) {
            Potential::firstOrCreate(['slug' => $item['slug']], $item);
        }
    }
}