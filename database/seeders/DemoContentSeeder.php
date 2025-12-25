<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo users if they don't exist
        $adminUser = User::firstOrCreate(
            ['email' => 'adminnusapress@gmail.com'],
            [
                'name' => 'Admin Nusa Press',
                'password' => Hash::make('nusapressadmin'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $editorUser = User::firstOrCreate(
            ['email' => 'editor@nusapress.com'],
            [
                'name' => 'Editor Nusa Press',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $demoUser = User::firstOrCreate(
            ['email' => 'user@demo.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create categories if they don't exist
        $categories = [
            ['name' => 'Politik', 'slug' => 'politik', 'description' => 'Berita politik terkini'],
            ['name' => 'Ekonomi', 'slug' => 'ekonomi', 'description' => 'Berita ekonomi dan bisnis'],
            ['name' => 'Teknologi', 'slug' => 'teknologi', 'description' => 'Berita teknologi dan inovasi'],
            ['name' => 'Olahraga', 'slug' => 'olahraga', 'description' => 'Berita olahraga terkini'],
            ['name' => 'Hiburan', 'slug' => 'hiburan', 'description' => 'Berita hiburan dan selebriti'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan', 'description' => 'Berita kesehatan dan gaya hidup'],
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }

        // Create demo articles if they don't exist
        $articles = [
            [
                'title' => 'Perkembangan Teknologi AI di Indonesia Semakin Pesat',
                'slug' => 'perkembangan-teknologi-ai-di-indonesia-semakin-pesat',
                'excerpt' => 'Indonesia menunjukkan kemajuan signifikan dalam adopsi teknologi kecerdasan buatan di berbagai sektor.',
                'content' => '<p>Indonesia menunjukkan kemajuan yang sangat signifikan dalam adopsi teknologi kecerdasan buatan (AI) di berbagai sektor. Pemerintah dan sektor swasta bekerja sama untuk mengembangkan ekosistem AI yang kuat.</p><p>Berbagai startup teknologi lokal mulai mengembangkan solusi AI untuk mengatasi tantangan di bidang pendidikan, kesehatan, dan transportasi. Hal ini menunjukkan bahwa Indonesia siap bersaing di era digital.</p><p>Dengan dukungan infrastruktur yang terus berkembang dan sumber daya manusia yang berkualitas, Indonesia diprediksi akan menjadi salah satu pemain utama dalam industri AI di Asia Tenggara.</p>',
                'category' => 'teknologi',
                'user' => $adminUser,
                'is_featured' => true,
                'status' => 'published',
                'view_count' => 1250,
            ],
            [
                'title' => 'Ekonomi Digital Indonesia Tumbuh 20% di Kuartal Pertama',
                'slug' => 'ekonomi-digital-indonesia-tumbuh-20-di-kuartal-pertama',
                'excerpt' => 'Pertumbuhan ekonomi digital Indonesia mencapai 20% pada kuartal pertama tahun ini, didorong oleh sektor e-commerce dan fintech.',
                'content' => '<p>Ekonomi digital Indonesia menunjukkan pertumbuhan yang sangat menggembirakan dengan mencapai 20% pada kuartal pertama tahun ini. Pertumbuhan ini didorong oleh sektor e-commerce dan financial technology (fintech) yang terus berkembang pesat.</p><p>Sektor e-commerce menjadi kontributor utama dengan pertumbuhan transaksi online yang meningkat drastis. Platform-platform lokal seperti Tokopedia, Shopee, dan Bukalapak mencatat peningkatan signifikan dalam jumlah pengguna dan nilai transaksi.</p><p>Di sisi fintech, layanan pembayaran digital dan pinjaman online juga mengalami pertumbuhan yang luar biasa, menunjukkan bahwa masyarakat Indonesia semakin terbuka terhadap inovasi teknologi finansial.</p>',
                'category' => 'ekonomi',
                'user' => $editorUser,
                'is_featured' => false,
                'status' => 'published',
                'view_count' => 890,
            ],
            [
                'title' => 'Timnas Indonesia Lolos ke Semifinal Piala AFF 2024',
                'slug' => 'timnas-indonesia-lolos-ke-semifinal-piala-aff-2024',
                'excerpt' => 'Tim nasional Indonesia berhasil mengalahkan Thailand 2-1 dan melaju ke semifinal Piala AFF 2024.',
                'content' => '<p>Tim nasional Indonesia berhasil mencatatkan prestasi membanggakan dengan mengalahkan Thailand 2-1 dalam pertandingan perempat final Piala AFF 2024. Kemenangan ini mengantarkan Garuda ke semifinal turnamen bergengsi Asia Tenggara.</p><p>Gol kemenangan Indonesia dicetak oleh Egy Maulana Vikri pada menit ke-78 setelah sebelumnya Thailand sempat unggul lebih dulu. Penampilan apik para pemain muda Indonesia menjadi sorotan utama dalam pertandingan ini.</p><p>Pelatih Shin Tae-yong mengapresiasi kerja keras para pemain dan optimis bisa melangkah lebih jauh di semifinal nanti. Dukungan suporter Indonesia yang luar biasa juga menjadi motivasi tambahan bagi tim.</p>',
                'category' => 'olahraga',
                'user' => $adminUser,
                'is_featured' => false,
                'status' => 'published',
                'view_count' => 2100,
            ],
            [
                'title' => 'Kebijakan Baru Pemerintah untuk Mendukung UMKM Digital',
                'slug' => 'kebijakan-baru-pemerintah-untuk-mendukung-umkm-digital',
                'excerpt' => 'Pemerintah meluncurkan program bantuan khusus untuk UMKM yang ingin bertransformasi digital.',
                'content' => '<p>Pemerintah Indonesia meluncurkan kebijakan baru berupa program bantuan khusus untuk Usaha Mikro, Kecil, dan Menengah (UMKM) yang ingin bertransformasi digital. Program ini bertujuan untuk meningkatkan daya saing UMKM di era digital.</p><p>Bantuan yang diberikan meliputi pelatihan digital marketing, subsidi platform e-commerce, dan akses ke teknologi pembayaran digital. Program ini diharapkan dapat membantu jutaan UMKM di Indonesia untuk berkembang lebih pesat.</p><p>Menteri Koperasi dan UKM menyatakan bahwa transformasi digital adalah kunci keberhasilan UMKM di masa depan. Dengan dukungan pemerintah, diharapkan UMKM Indonesia dapat bersaing tidak hanya di pasar domestik tetapi juga internasional.</p>',
                'category' => 'politik',
                'user' => $editorUser,
                'is_featured' => false,
                'status' => 'published',
                'view_count' => 750,
            ],
            [
                'title' => 'Festival Film Indonesia 2024 Hadirkan Karya-Karya Terbaik',
                'slug' => 'festival-film-indonesia-2024-hadirkan-karya-karya-terbaik',
                'excerpt' => 'Festival Film Indonesia 2024 menampilkan 50 film terbaik dari seluruh nusantara dengan beragam genre.',
                'content' => '<p>Festival Film Indonesia (FFI) 2024 kembali digelar dengan menampilkan 50 film terbaik dari seluruh nusantara. Festival yang berlangsung selama satu minggu ini menampilkan beragam genre mulai dari drama, komedi, hingga dokumenter.</p><p>Tahun ini, FFI memberikan perhatian khusus pada film-film yang mengangkat isu sosial dan budaya lokal. Beberapa film yang menjadi sorotan antara lain "Laskar Pelangi: The Next Generation" dan "Bumi Manusia: Revolusi".</p><p>Ketua panitia FFI 2024 menyatakan bahwa kualitas film Indonesia terus meningkat dari tahun ke tahun. Festival ini diharapkan dapat menjadi ajang untuk memperkenalkan sinema Indonesia ke kancah internasional.</p>',
                'category' => 'hiburan',
                'user' => $adminUser,
                'is_featured' => false,
                'status' => 'published',
                'view_count' => 650,
            ],
            [
                'title' => 'Penelitian Terbaru: Manfaat Olahraga Rutin untuk Kesehatan Mental',
                'slug' => 'penelitian-terbaru-manfaat-olahraga-rutin-untuk-kesehatan-mental',
                'excerpt' => 'Studi terbaru menunjukkan bahwa olahraga rutin dapat mengurangi risiko depresi hingga 30%.',
                'content' => '<p>Penelitian terbaru yang dilakukan oleh tim ahli dari Universitas Indonesia menunjukkan bahwa olahraga rutin dapat mengurangi risiko depresi hingga 30%. Studi yang melibatkan 5.000 responden ini berlangsung selama dua tahun.</p><p>Hasil penelitian menunjukkan bahwa orang yang berolahraga minimal 30 menit setiap hari memiliki tingkat stres yang lebih rendah dan kualitas tidur yang lebih baik. Olahraga juga terbukti meningkatkan produksi hormon endorfin yang membuat perasaan lebih bahagia.</p><p>Para ahli merekomendasikan kombinasi olahraga kardio dan latihan kekuatan untuk mendapatkan manfaat optimal bagi kesehatan mental. Olahraga sederhana seperti jalan kaki, bersepeda, atau berenang sudah cukup efektif.</p>',
                'category' => 'kesehatan',
                'user' => $editorUser,
                'is_featured' => false,
                'status' => 'published',
                'view_count' => 980,
            ],
        ];

        foreach ($articles as $articleData) {
            $category = Category::where('slug', $articleData['category'])->first();
            
            if ($category && !Article::where('slug', $articleData['slug'])->exists()) {
                Article::create([
                    'title' => $articleData['title'],
                    'slug' => $articleData['slug'],
                    'excerpt' => $articleData['excerpt'],
                    'content' => $articleData['content'],
                    'category_id' => $category->id,
                    'user_id' => $articleData['user']->id,
                    'is_featured' => $articleData['is_featured'],
                    'status' => $articleData['status'],
                    'view_count' => $articleData['view_count'],
                    'published_at' => now()->subDays(rand(1, 30)),
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }

        $this->command->info('Demo content created successfully!');
    }
}