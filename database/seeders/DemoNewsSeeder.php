<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoNewsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@blog.test')->firstOrFail();
        $categories = Category::pluck('id', 'slug');
        $articles = [
            ['nasional', 'Ruang Hijau di Pesisir Manado Jadi Tempat Belajar Warga', 'Jalur pejalan kaki dan taman pesisir menjadi lokasi kegiatan akhir pekan.', 'Pada akhir pekan, warga dalam skenario ini berkumpul di taman pesisir untuk mengenali tanaman pantai. Kelompok belajar berjalan menyusuri jalur pejalan kaki sambil mencatat kondisi bibit yang tumbuh di dekat pantai.', 'Pengelola mengajak peserta membawa botol minum sendiri dan memakai tempat sampah terpilah. Catatan pengamatan akan dipakai untuk menentukan tanaman yang cocok untuk kegiatan berikutnya.'],
            ['nasional', 'Relawan Membuka Kelas Baca di Sudut Permukiman', 'Warga memanfaatkan ruang bersama untuk sesi membaca anak setiap pekan.', 'Relawan di lingkungan perumahan menata buku berdasarkan usia pembaca. Anak-anak boleh memilih bacaan dan menceritakan satu bagian yang mereka sukai kepada kelompok kecil.', 'Buku pinjaman dicatat dengan kartu sederhana. Relawan meminta masukan dari orang tua tentang jam kegiatan yang mudah dijangkau.'],
            ['teknologi', 'Mahasiswa Uji Sensor untuk Memantau Panel Surya', 'Prototipe kampus mencatat suhu panel dan perubahan produksi listrik sepanjang hari.', 'Tim mahasiswa memasang sensor suhu dan pencatat tegangan pada panel kecil. Mereka membandingkan hasil pagi dan siang untuk mengetahui pengaruh cahaya serta suhu permukaan panel.', 'Uji coba berikutnya akan membandingkan dua sudut pemasangan. Data akan dipakai sebagai bahan praktikum energi terbarukan.'],
            ['teknologi', 'Kebun Komunitas Mencoba Penyiraman Hemat Air', 'Penyiraman menggunakan irigasi tetes untuk menjaga kelembapan tanah.', 'Anggota kebun komunitas memasang selang tipis di beberapa petak sayuran. Mereka membandingkan lama penyiraman dan kondisi tanah pada petak dengan selang tetes dan petak dengan metode biasa.', 'Hasil dicatat setiap pagi sebelum penyiraman. Kelompok juga memeriksa ujung selang secara berkala agar aliran tidak tersumbat.'],
            ['ekonomi', 'Pedagang Pasar Menata Produk Segar untuk Belanja Pagi', 'Penataan lapak memudahkan pembeli membandingkan pilihan ikan dan sayuran.', 'Pedagang mulai menyiapkan lapak sebelum pasar ramai. Ikan segar dikelompokkan menurut jenis, sedangkan sayuran dipisahkan sesuai ukuran dan kondisi.', 'Pedagang ingin menguji pencatatan penjualan harian untuk memperkirakan persediaan. Harapannya, barang tersisa bisa berkurang menjelang akhir hari.'],
            ['ekonomi', 'Perajin Lokal Menguji Kemasan untuk Tas Anyaman', 'Kelompok usaha kecil menyiapkan kemasan yang melindungi bentuk tas selama pengiriman.', 'Perajin menimbang beberapa ukuran kotak dan mencoba pelindung berbahan kertas. Mereka mencatat apakah tas tetap rapi setelah dibawa dalam perjalanan singkat.', 'Kelompok akan meminta beberapa pembeli mencoba membuka paket dan memberi masukan. Biaya bahan juga dicatat agar harga jual tetap terjangkau.'],
            ['olahraga', 'Komunitas Lari Menyiapkan Rute Pagi di Tepi Laut', 'Rute pendek di jalur pesisir disiapkan untuk pelari pemula.', 'Koordinator mengajak anggota berjalan lebih dulu untuk menilai tempat menyeberang dan titik berkumpul. Rute dibuat melingkar sehingga peserta bisa kembali ke titik awal dengan mudah.', 'Pada hari kegiatan, kelompok membagi peserta menurut kecepatan. Setiap kelompok berangkat setelah menjalani pemanasan bersama.'],
            ['olahraga', 'Klub Bulu Tangkis Latih Gerak Kaki Pemain Muda', 'Sesi klub berfokus pada langkah awal dan posisi kembali ke tengah lapangan.', 'Pelatih memberi tanda pada lantai untuk membantu pemain mengenali arah langkah. Latihan dimulai tanpa kok, kemudian dilanjutkan dengan umpan pendek.', 'Pemain berpasangan untuk bergantian mengamati gerak kaki. Mereka mencatat satu hal yang berhasil dan satu gerakan yang ingin diperbaiki.'],
            ['hiburan', 'Komunitas Seni Menyusun Pementasan Musik Terbuka', 'Tim masih menyiapkan susunan pertunjukan dan tata panggung.', 'Kelompok seni menyiapkan latihan gabungan untuk pertunjukan di ruang terbuka. Pengisi acara akan mencoba urutan masuk panggung dan memeriksa keseimbangan suara instrumen.', 'Panitia masih mencatat kebutuhan teknis dari setiap kelompok. Jadwal pementasan akan disusun setelah latihan selesai.'],
        ];

        foreach ($articles as $index => [$category, $title, $excerpt, $first, $second]) {
            $path = 'posts/demo-'.($index + 1).'.webp';
            $published = $index < 8;
            $admin->posts()->firstOrCreate(['slug' => Str::slug($title)], [
                'title' => $title,
                'category_id' => $categories[$category],
                'excerpt' => $excerpt,
                'body' => $first."\n\n".$second."\n\nArtikel fiktif untuk demonstrasi praktikum. Gambar merupakan ilustrasi buatan AI.",
                'image' => $path,
                'is_published' => $published,
                'is_featured' => in_array($index, [0, 2, 4, 6], true),
                'published_at' => $published ? now()->subHours($index + 1) : null,
            ]);

            if (! Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, file_get_contents(database_path('seeders/images/'.basename($path))));
            }
        }
    }
}
