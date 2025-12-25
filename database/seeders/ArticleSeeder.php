<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = \App\Models\Category::all();
        $users = \App\Models\User::all();

        $articles = [
            [
                'title' => 'Perkembangan Teknologi AI di Indonesia Tahun 2024',
                'excerpt' => 'Indonesia mengalami perkembangan pesat dalam adopsi teknologi kecerdasan buatan di berbagai sektor industri.',
                'content' => 'Teknologi kecerdasan buatan (AI) semakin berkembang pesat di Indonesia. Berbagai perusahaan teknologi lokal mulai mengadopsi AI untuk meningkatkan efisiensi operasional mereka. Pemerintah juga mendukung pengembangan AI melalui berbagai program dan inisiatif strategis.

Sektor perbankan menjadi salah satu yang paling aktif dalam mengimplementasikan AI, terutama untuk chatbot customer service dan sistem deteksi fraud. Sementara itu, sektor e-commerce juga memanfaatkan AI untuk sistem rekomendasi produk dan analisis perilaku konsumen.

Tantangan utama yang dihadapi adalah ketersediaan talent AI yang masih terbatas dan infrastruktur teknologi yang perlu terus dikembangkan. Namun, dengan dukungan pemerintah dan investasi swasta yang terus meningkat, masa depan AI di Indonesia terlihat sangat menjanjikan.',
                'category' => 'Teknologi',
                'status' => 'published',
                'is_featured' => true,
                'view_count' => 1250,
            ],
            [
                'title' => 'Ekonomi Digital Indonesia Tumbuh 20% di Kuartal III',
                'excerpt' => 'Pertumbuhan ekonomi digital Indonesia mencapai 20% pada kuartal ketiga tahun ini, didorong oleh sektor e-commerce dan fintech.',
                'content' => 'Ekonomi digital Indonesia menunjukkan pertumbuhan yang sangat positif dengan mencapai 20% pada kuartal ketiga tahun ini. Pertumbuhan ini didorong oleh meningkatnya adopsi teknologi digital di berbagai sektor.

Sektor e-commerce menjadi kontributor utama dengan pertumbuhan transaksi online yang mencapai 35%. Platform-platform marketplace lokal berhasil menarik lebih banyak UMKM untuk bergabung dan menjual produk mereka secara online.

Fintech juga mengalami pertumbuhan signifikan, terutama dalam layanan pembayaran digital dan pinjaman online. Bank Indonesia mencatat bahwa transaksi pembayaran digital meningkat 40% dibandingkan periode yang sama tahun lalu.',
                'category' => 'Ekonomi',
                'status' => 'published',
                'is_featured' => false,
                'view_count' => 890,
            ],
            [
                'title' => 'Timnas Indonesia Lolos ke Piala Asia 2024',
                'excerpt' => 'Tim nasional sepak bola Indonesia berhasil lolos ke Piala Asia 2024 setelah mengalahkan Thailand dengan skor 2-1.',
                'content' => 'Tim nasional sepak bola Indonesia berhasil meraih tiket ke Piala Asia 2024 setelah mengalahkan Thailand dengan skor 2-1 dalam pertandingan kualifikasi yang berlangsung di Stadion Gelora Bung Karno.

Gol kemenangan Indonesia dicetak oleh Egy Maulana Vikri pada menit ke-78 setelah sebelumnya Thailand sempat unggul lebih dulu melalui gol Chanathip Songkrasin. Indonesia kemudian menyamakan kedudukan melalui gol Witan Sulaeman pada menit ke-65.

Pelatih Shin Tae-yong mengapresiasi permainan anak asuhnya yang mampu tampil dengan mental juara. "Ini adalah hasil kerja keras seluruh tim. Kami akan persiapkan diri dengan baik untuk Piala Asia nanti," ujar pelatih asal Korea Selatan tersebut.',
                'category' => 'Olahraga',
                'status' => 'published',
                'is_featured' => false,
                'view_count' => 2100,
            ],
            [
                'title' => 'Kebijakan Baru Pemerintah untuk UMKM',
                'excerpt' => 'Pemerintah meluncurkan paket kebijakan baru untuk mendukung pertumbuhan UMKM di era digital.',
                'content' => 'Pemerintah Indonesia meluncurkan paket kebijakan baru yang dirancang khusus untuk mendukung pertumbuhan Usaha Mikro, Kecil, dan Menengah (UMKM) di era digital. Kebijakan ini mencakup berbagai insentif dan program pemberdayaan.

Program utama meliputi bantuan digitalisasi UMKM, pelatihan literasi digital, dan akses pembiayaan yang lebih mudah. Pemerintah juga menyediakan platform khusus untuk membantu UMKM memasarkan produk mereka secara online.

Menteri Koperasi dan UKM menyatakan bahwa target program ini adalah meningkatkan kontribusi UMKM terhadap PDB nasional menjadi 65% dalam tiga tahun ke depan. "UMKM adalah tulang punggung ekonomi Indonesia, dan kami berkomitmen untuk terus mendukung pertumbuhan mereka," ujarnya.',
                'category' => 'Politik',
                'status' => 'published',
                'is_featured' => false,
                'view_count' => 750,
            ],
            [
                'title' => 'Film Indonesia Raih Penghargaan di Festival Cannes',
                'excerpt' => 'Film Indonesia "Nusantara" berhasil meraih penghargaan Best Cinematography di Festival Film Cannes 2024.',
                'content' => 'Film Indonesia berjudul "Nusantara" berhasil mengharumkan nama bangsa dengan meraih penghargaan Best Cinematography di Festival Film Cannes 2024. Film yang disutradarai oleh Joko Anwar ini mendapat apresiasi tinggi dari juri internasional.

"Nusantara" mengangkat cerita tentang kearifan lokal Indonesia yang dikemas dalam sinematografi yang memukau. Film ini menampilkan keindahan alam Indonesia dari Sabang sampai Merauke dengan teknik pengambilan gambar yang inovatif.

Sutradara Joko Anwar mengungkapkan rasa bangganya atas pencapaian ini. "Ini adalah bukti bahwa sinema Indonesia mampu bersaing di kancah internasional. Kami berharap ini dapat membuka jalan bagi film-film Indonesia lainnya," katanya dalam konferensi pers.',
                'category' => 'Hiburan',
                'status' => 'published',
                'is_featured' => false,
                'view_count' => 1100,
            ],
        ];

        foreach ($articles as $articleData) {
            $category = $categories->where('name', $articleData['category'])->first();
            $user = $users->random();

            \App\Models\Article::create([
                'title' => $articleData['title'],
                'excerpt' => $articleData['excerpt'],
                'content' => $articleData['content'],
                'category_id' => $category->id,
                'user_id' => $user->id,
                'status' => $articleData['status'],
                'is_featured' => $articleData['is_featured'],
                'view_count' => $articleData['view_count'],
                'published_at' => now()->subDays(rand(1, 7)),
            ]);
        }
    }
}
