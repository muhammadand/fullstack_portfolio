<?php

namespace App\Support;

use App\Models\BusinessCategory;
use App\Models\ClientProposal;

/**
 * Halaman SEO "Jasa Pembuatan Website [Jenis Usaha]" (/jasa-pembuatan-website/{slug}).
 * Menargetkan pencarian yang siap beli ("jasa website klinik", "bikin website cafe", ...),
 * dengan contoh website nyata dari template demo kategori (resources/views/client-proposals/{template}).
 */
class NichePages
{
    /** @return array<string, array<string, mixed>> */
    public static function all(): array
    {
        return [
            'klinik' => [
                'template' => 'klinik', 'name' => 'Klinik & Praktik Dokter', 'short' => 'Klinik', 'icon' => 'fa-stethoscope',
                'sample' => 'Klinik Sehat Sentosa', 'package' => 'website_gold',
                'keywords' => 'jasa pembuatan website klinik, website praktik dokter, website klinik gigi, website klinik kecantikan',
                'intro' => 'Pasien sekarang mencari klinik lewat Google sebelum datang. Website klinik yang rapi membuat calon pasien yakin, melihat jadwal dokter, dan langsung booking lewat WhatsApp.',
                'problems' => ['Pasien menelepon hanya untuk tanya jadwal dan harga', 'Klinik kalah tampil di Google dari klinik sebelah', 'Antrean menumpuk karena tidak ada booking online'],
                'features' => ['Profil dokter, poli, dan jadwal praktik', 'Daftar layanan & harga perawatan', 'Booking jadwal langsung ke WhatsApp', 'Tombol lokasi Google Maps & ulasan pasien', 'Artikel kesehatan untuk SEO'],
                'faq' => [
                    ['Berapa biaya pembuatan website klinik?', 'Website klinik mulai Rp700.000 untuk landing page 1 halaman. Paket yang paling cocok untuk klinik adalah Website Gold Rp1.600.000: hingga 5 halaman, daftar layanan dan harga, form booking ke WhatsApp, serta domain dan hosting 1 tahun.'],
                    ['Apakah website klinik bisa untuk booking pasien?', 'Bisa. Pasien memilih layanan dan jadwal, lalu data booking langsung terkirim ke WhatsApp klinik. Untuk antrean dan rekam medis lengkap tersedia paket Platinum berupa web app.'],
                ],
            ],
            'cafe' => [
                'template' => 'cafe', 'name' => 'Cafe, Coffee Shop & Restoran', 'short' => 'Cafe', 'icon' => 'fa-mug-hot',
                'sample' => 'Kopi Senja', 'package' => 'website_gold',
                'keywords' => 'jasa pembuatan website cafe, website coffee shop, website restoran, menu online cafe',
                'intro' => 'Orang memilih tempat nongkrong dari foto dan menu yang mereka lihat di HP. Website cafe menampilkan suasana, menu lengkap dengan harga, dan memudahkan reservasi atau pesan antar.',
                'problems' => ['Menu hanya ada di foto Instagram yang sulit dicari', 'Pelanggan tanya harga dan jam buka berulang-ulang', 'Bergantung penuh pada aplikasi ojek online yang potongannya besar'],
                'features' => ['Menu digital lengkap dengan foto & harga', 'Reservasi meja dan pesan antar via WhatsApp', 'Galeri suasana cafe', 'QR menu untuk meja', 'Lokasi, jam buka, dan ulasan Google'],
                'faq' => [
                    ['Berapa biaya website cafe?', 'Mulai Rp700.000 untuk landing page menu. Paket Website Gold Rp1.600.000 cocok untuk cafe: menu lengkap dengan harga, reservasi ke WhatsApp, galeri, dan domain .com.'],
                    ['Apakah bisa dibuat menu QR untuk meja?', 'Bisa. Menu digital di website bisa diakses lewat QR di meja, sehingga pelanggan melihat menu terbaru tanpa mencetak ulang.'],
                ],
            ],
            'kursus' => [
                'template' => 'lpk', 'name' => 'Kursus, LPK & Bimbel', 'short' => 'Kursus & LPK', 'icon' => 'fa-graduation-cap',
                'sample' => 'LPK Cahaya Prestasi', 'package' => 'website_gold',
                'keywords' => 'jasa pembuatan website lpk, website kursus, website bimbel, website lembaga pelatihan',
                'intro' => 'Calon peserta dan orang tua membandingkan lembaga kursus dari website: program, biaya, jadwal, dan bukti alumni. Website yang meyakinkan langsung meningkatkan pendaftaran.',
                'problems' => ['Info program dan biaya tersebar di banyak chat', 'Pendaftaran masih manual lewat formulir kertas', 'Sulit membuktikan kualitas lembaga ke calon peserta'],
                'features' => ['Halaman program, jadwal, dan biaya', 'Formulir pendaftaran online', 'Testimoni dan galeri alumni', 'Artikel & info kegiatan', 'Ujian online/LMS untuk paket Platinum'],
                'faq' => [
                    ['Berapa biaya website untuk LPK atau bimbel?', 'Mulai Rp700.000. Untuk lembaga dengan beberapa program, paket Website Gold Rp1.600.000 sudah termasuk halaman program, formulir pendaftaran, dan blog kegiatan.'],
                    ['Apakah bisa sekalian sistem ujian online?', 'Bisa melalui paket Website Platinum (web app) yang mencakup LMS, ujian online, dan data peserta.'],
                ],
            ],
            'parfum' => [
                'template' => 'parfum', 'name' => 'Toko Parfum & Produk Kecantikan', 'short' => 'Parfum', 'icon' => 'fa-spray-can-sparkles',
                'sample' => 'Aroma Nusantara', 'package' => 'website_diamond',
                'keywords' => 'jasa pembuatan website toko parfum, website toko online parfum, website skincare',
                'intro' => 'Produk wangi dan kecantikan dijual lewat kesan. Website toko online dengan katalog elegan membuat brand kamu terlihat premium dan pembeli bisa checkout tanpa bolak-balik chat.',
                'problems' => ['Katalog produk hanya di story yang cepat hilang', 'Pembeli ragu karena tidak ada toko resmi', 'Rekap pesanan dari banyak chat bikin salah kirim'],
                'features' => ['Katalog produk dengan varian & harga', 'Keranjang belanja ke WhatsApp', 'Pembayaran QRIS otomatis', 'Panel admin untuk stok & produk', 'Halaman reseller/agen'],
                'faq' => [
                    ['Berapa biaya website toko online parfum?', 'Paket yang disarankan adalah Website Diamond Rp2.000.000: toko online dengan keranjang ke WhatsApp, pembayaran QRIS otomatis, dan panel admin untuk update produk sendiri.'],
                    ['Apakah saya bisa update produk sendiri?', 'Bisa. Paket Diamond ke atas dilengkapi panel admin untuk menambah produk, mengubah harga, dan mengatur stok tanpa bantuan developer.'],
                ],
            ],
            'rental-mobil' => [
                'template' => 'rental-mobil', 'name' => 'Rental & Sewa Mobil', 'short' => 'Rental Mobil', 'icon' => 'fa-car',
                'sample' => 'Jaya Rent Car', 'package' => 'website_gold',
                'keywords' => 'jasa pembuatan website rental mobil, website sewa mobil, website rent car',
                'intro' => 'Penyewa mobil hampir selalu mencari di Google, apalagi wisatawan dari luar kota. Website rental menampilkan armada, harga sewa, dan syarat dengan jelas sehingga pemesanan langsung masuk.',
                'problems' => ['Kalah dari rental besar yang muncul di Google', 'Penyewa tanya harga per unit satu per satu', 'Jadwal unit sering bentrok karena dicatat manual'],
                'features' => ['Katalog armada & harga sewa', 'Form pemesanan dengan tanggal ke WhatsApp', 'Syarat & ketentuan sewa', 'Paket lepas kunci / dengan sopir', 'Kalender ketersediaan unit (Platinum)'],
                'faq' => [
                    ['Berapa biaya website rental mobil?', 'Mulai Rp700.000. Paket Website Gold Rp1.600.000 paling banyak dipilih rental: katalog armada dengan harga, form pemesanan ke WhatsApp, dan domain .com.'],
                    ['Bisa ada jadwal ketersediaan mobil?', 'Bisa melalui paket Platinum berupa sistem booking dengan kalender unit agar tidak terjadi jadwal bentrok.'],
                ],
            ],
            'olahraga' => [
                'template' => 'sport', 'name' => 'Gym, Lapangan & Sport Center', 'short' => 'Sport Center', 'icon' => 'fa-dumbbell',
                'sample' => 'Arena Juara', 'package' => 'website_gold',
                'keywords' => 'jasa pembuatan website gym, website lapangan futsal, website booking lapangan badminton, website sport center',
                'intro' => 'Pemain mencari lapangan kosong dan harga sewa lewat HP. Website sport center dengan jadwal dan booking online membuat lapangan lebih penuh tanpa admin harus membalas chat terus.',
                'problems' => ['Admin sibuk membalas tanya jadwal kosong', 'Jam sepi tidak terisi karena tidak terlihat', 'Member gym sulit dipantau'],
                'features' => ['Daftar lapangan/kelas & harga', 'Booking jadwal ke WhatsApp', 'Paket member & promo jam sepi', 'Galeri fasilitas', 'Sistem booking otomatis (Platinum)'],
                'faq' => [
                    ['Berapa biaya website booking lapangan?', 'Mulai Rp700.000. Untuk booking dengan jadwal, paket Website Gold Rp1.600.000 sudah termasuk daftar harga dan form booking ke WhatsApp. Booking otomatis dengan slot jam tersedia di paket Platinum.'],
                    ['Apakah cocok untuk gym dengan member?', 'Cocok. Website menampilkan paket member dan kelas, dan paket Platinum bisa menambah sistem membership.'],
                ],
            ],
            'travel' => [
                'template' => 'travel', 'name' => 'Travel, Tour & Shuttle', 'short' => 'Travel', 'icon' => 'fa-van-shuttle',
                'sample' => 'Nusa Travel', 'package' => 'website_gold',
                'keywords' => 'jasa pembuatan website travel, website tour and travel, website shuttle, website umroh',
                'intro' => 'Bisnis travel bergantung pada kepercayaan. Website resmi dengan rute, jadwal, harga, dan legalitas membuat calon penumpang berani pesan dan bayar di muka.',
                'problems' => ['Calon penumpang takut penipuan travel', 'Jadwal dan rute berubah tapi info lama masih beredar', 'Pemesanan menumpuk di chat pribadi'],
                'features' => ['Rute, jadwal, dan harga tiket', 'Form pemesanan kursi ke WhatsApp', 'Paket tour/umroh dengan itinerary', 'Legalitas & testimoni penumpang', 'Pembayaran QRIS (Diamond)'],
                'faq' => [
                    ['Berapa biaya website travel?', 'Mulai Rp700.000. Paket Website Gold Rp1.600.000 cocok untuk travel: halaman rute dan jadwal, paket tour, form pemesanan ke WhatsApp, dan domain .com.'],
                    ['Apakah bisa menerima pembayaran online?', 'Bisa. Paket Website Diamond menyediakan pembayaran QRIS otomatis.'],
                ],
            ],
            'wedding' => [
                'template' => 'wedding', 'name' => 'Wedding Organizer & Dekorasi', 'short' => 'Wedding', 'icon' => 'fa-ring',
                'sample' => 'Kirana Wedding', 'package' => 'website_gold',
                'keywords' => 'jasa pembuatan website wedding organizer, website WO, website dekorasi pernikahan, website MUA',
                'intro' => 'Calon pengantin memilih vendor dari portofolio. Website wedding yang elegan menampilkan galeri acara, paket harga, dan testimoni, lalu mengarahkan mereka untuk konsultasi.',
                'problems' => ['Portofolio tenggelam di feed Instagram', 'Calon klien minta pricelist berulang-ulang', 'Sulit terlihat profesional dibanding WO besar'],
                'features' => ['Galeri portofolio acara HD', 'Paket & pricelist pernikahan', 'Form konsultasi/booking tanggal', 'Testimoni pasangan', 'Katalog vendor partner'],
                'faq' => [
                    ['Berapa biaya website wedding organizer?', 'Mulai Rp700.000. Paket Website Gold Rp1.600.000 paling cocok: galeri portofolio, halaman paket dan harga, form konsultasi ke WhatsApp, serta domain .com.'],
                    ['Apakah bisa menampilkan banyak foto tanpa lambat?', 'Bisa. Foto dioptimalkan otomatis agar galeri tetap cepat dibuka di HP.'],
                ],
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        $page = static::all()[$slug] ?? null;

        return $page ? ['slug' => $slug] + $page : null;
    }

    /** FAQ lengkap: khusus jenis usaha + pertanyaan umum (proses & pembayaran). */
    public static function faq(array $page): array
    {
        return array_merge($page['faq'], [
            ['Berapa lama website '.strtolower($page['short']).' selesai?', 'Landing page selesai 3–5 hari kerja, website 5 halaman 5–7 hari kerja, dan toko online 7–10 hari kerja setelah materi (logo, foto, info usaha) lengkap.'],
            ['Bagaimana cara pembayarannya?', 'Bayar DP 50% lewat QRIS untuk mulai pengerjaan, sisanya setelah website selesai dan siap online. Domain dan hosting tahun pertama sudah termasuk.'],
        ]);
    }

    /** Proposal contoh (dibuat sekali) agar template demo bisa ditampilkan lengkap dengan link-linknya. */
    public static function exampleProposal(array $page): ClientProposal
    {
        $cat = BusinessCategory::firstOrCreate(['slug' => $page['template']], ['name' => $page['short']]);

        return ClientProposal::firstOrCreate(['slug' => 'contoh-'.$page['slug']], [
            'business_category_id' => $cat->id,
            'brand_name' => $page['sample'],
            'client_name' => $page['sample'],
            'wa_number' => config('services.whatsapp.primary'),
            'status' => 'demo',
        ]);
    }
}
