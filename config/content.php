<?php

use App\Http\Middleware\SetLocale;
use App\Models\Lead;

// Skema konten situs: tiap group tampil sebagai satu tab di CMS (Konten Situs).
// Nilai 'default' dipakai sampai admin menyimpan perubahan.
$sel = fn (array $o) => $o;

$faqGroups = [];
foreach (SetLocale::LOCALES as $locale => $language) {
    $faq = require __DIR__."/../lang/$locale/faq.php";
    $marketing = require __DIR__."/../lang/$locale/marketing.php";
    $title = $faq['title'];
    unset($faq['title']);
    $faqGroups["faq-$locale"] = [
        'label' => 'FAQ',
        'fields' => [
            'title' => ['type' => 'text', 'label' => 'Judul halaman', 'default' => $title],
            'items' => [
                'type' => 'list', 'label' => 'Pertanyaan & jawaban',
                'fields' => [
                    'question' => ['type' => 'text', 'label' => 'Pertanyaan'],
                    'answer' => ['type' => 'textarea', 'label' => 'Jawaban'],
                ],
                'default' => [
                    ['question' => $marketing['lease_question'], 'answer' => $marketing['lease_terms']],
                    ...array_values($faq),
                ],
            ],
        ],
    ];
}

return [
    'groups' => [

        'menu' => [
            'label' => 'Menu & Logo',
            'fields' => [
                'logo' => ['type' => 'image', 'label' => 'Logo (PNG transparan, untuk latar hijau gelap)', 'default' => 'uploads/site/logo.png'],
                'cta_label' => ['type' => 'text', 'label' => 'Tombol di header', 'default' => 'Terima Price List'],
                'nav' => [
                    'type' => 'list', 'label' => 'Menu navigasi (urutan = urutan tampil)',
                    'fields' => [
                        'label' => ['type' => 'text', 'label' => 'Nama menu'],
                        'anchor' => ['type' => 'select', 'label' => 'Menuju bagian', 'options' => [
                            'about' => 'Tentang', 'location' => 'Lokasi', 'units' => 'Unit & Harga', 'payment' => 'Skema Pembayaran',
                            'progress' => 'Progres Pembangunan', 'facilities' => 'Fasilitas', 'floorplan' => 'Denah',
                            'gallery' => 'Galeri', 'roi' => 'Kalkulator ROI', 'market' => 'Potensi Pasar',
                            'developer' => 'Developer', 'management' => 'Property Management', 'inquiry' => 'Hubungi Kami',
                        ]],
                        'show' => ['type' => 'checkbox', 'label' => 'Tampilkan'],
                    ],
                    'default' => [
                        ['label' => 'Tentang', 'anchor' => 'about', 'show' => 1],
                        ['label' => 'Lokasi', 'anchor' => 'location', 'show' => 1],
                        ['label' => 'Unit & Harga', 'anchor' => 'units', 'show' => 1],
                        ['label' => 'Kalkulator ROI', 'anchor' => 'roi', 'show' => 1],
                        ['label' => 'Galeri', 'anchor' => 'gallery', 'show' => 1],
                        ['label' => 'Developer', 'anchor' => 'developer', 'show' => 1],
                        ['label' => 'Hubungi Kami', 'anchor' => 'inquiry', 'show' => 1],
                    ],
                ],
                'hidden_sections' => ['type' => 'text', 'label' => 'Sembunyikan bagian (isi id dipisah koma, mis. market,management)', 'default' => ''],
            ],
        ],

        'hero' => [
            'label' => 'Hero (Atas)',
            'fields' => [
                'image' => ['type' => 'image', 'label' => 'Foto latar', 'default' => 'uploads/site/hero.jpg'],
                'tag' => ['type' => 'text', 'label' => 'Label lokasi', 'default' => 'Kubu Anyar, Kuta — 10 menit dari Bandara Ngurah Rai'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Apartemen Investasi di Kuta, oleh PT Kizuna Jepang Indonesia'],
                'subtitle' => ['type' => 'textarea', 'label' => 'Sub-judul', 'default' => 'Properti investasi — bukan sewa bulanan. Leasehold 28 tahun, fully furnished saat serah terima. Harga mulai dari Rp890.000.000.'],
                'badge1' => ['type' => 'text', 'label' => 'Lencana 1', 'default' => 'Konstruksi sedang berjalan'],
                'badge2' => ['type' => 'text', 'label' => 'Lencana 2', 'default' => 'Rental Guarantee 8% — Khusus Tahun Pertama'],
                'stats' => [
                    'type' => 'list', 'label' => 'Angka ringkas',
                    'fields' => ['value' => ['type' => 'text', 'label' => 'Angka'], 'label' => ['type' => 'text', 'label' => 'Keterangan']],
                    'default' => [
                        ['value' => 'Rp890 juta', 'label' => 'Harga mulai'],
                        ['value' => '28 Tahun', 'label' => 'Leasehold'],
                        ['value' => '10 Menit', 'label' => 'Ke Bandara'],
                        ['value' => 'Fully Furnished', 'label' => 'Saat serah terima Jan 2028'],
                    ],
                ],
                'cta1' => ['type' => 'text', 'label' => 'Tombol utama', 'default' => 'Terima Price List & Simulasi Pendapatan Bersih'],
                'cta2' => ['type' => 'text', 'label' => 'Tombol kedua', 'default' => 'Jadwalkan Kunjungan'],
                'note' => ['type' => 'text', 'label' => 'Catatan di bawah tombol', 'default' => 'PBG (Persetujuan Bangunan Gedung) Nomor: SK-PBG-510301-21102026-004 telah terbit. Fase 1 — 31 unit.'],
            ],
        ],

        'instagram' => [
            'label' => 'Instagram',
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Dari Instagram'],
                'handle' => ['type' => 'text', 'label' => 'Akun', 'default' => '@balehaven'],
                'url' => ['type' => 'url', 'label' => 'Link Instagram', 'default' => 'https://www.instagram.com/balehaven/'],
                'items' => [
                    'type' => 'list', 'label' => 'Kartu konten',
                    'fields' => [
                        'title' => ['type' => 'text', 'label' => 'Judul'],
                        'text' => ['type' => 'textarea', 'label' => 'Teks'],
                        'url' => ['type' => 'url', 'label' => 'Link postingan'],
                        'image' => ['type' => 'image', 'label' => 'Gambar (opsional)'],
                    ],
                    'default' => [
                        ['title' => 'Leasehold vs Freehold', 'text' => 'Siapa bilang investasi properti harus selalu freehold? Leasehold 28 tahun mulai Rp890 juta.', 'url' => 'https://www.instagram.com/balehaven/', 'image' => ''],
                        ['title' => 'Why Bale Haven', 'text' => 'Lokasi strategis Kubu Anyar, Kuta — 10 menit dari bandara, fully furnished, dikelola profesional.', 'url' => 'https://www.instagram.com/balehaven/', 'image' => ''],
                        ['title' => 'Investment & Payment', 'text' => 'Investasi properti di Bali tanpa repot urus operasional harian sendiri.', 'url' => 'https://www.instagram.com/balehaven/', 'image' => ''],
                    ],
                ],
                'reels' => [
                    'type' => 'list', 'label' => 'Video Reels',
                    'fields' => [
                        'title' => ['type' => 'text', 'label' => 'Judul reel'],
                        'url' => ['type' => 'url', 'label' => 'Link reel Instagram (atau file .mp4)'],
                        'image' => ['type' => 'image', 'label' => 'Cover (opsional)'],
                    ],
                    'default' => [],
                ],
            ],
        ],

        'about' => [
            'label' => 'Tentang',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Tentang Kami'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Mengapa Bale Haven of Kuta'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Bale Haven hadir sebagai kawasan hunian vertikal eksklusif di Kubu Anyar, Kuta — dikembangkan dalam tiga fase oleh PT Kizuna Jepang Indonesia. Fase 1 menghadirkan 31 unit di atas lahan seluas 3.363 m², memberi ruang untuk fasilitas bersama yang lebih luas dan kepadatan hunian yang lebih nyaman dibanding apartemen sejenis di kawasan padat Kuta.'],
                'image' => ['type' => 'image', 'label' => 'Foto', 'default' => 'uploads/site/entrance.jpg'],
                'features' => [
                    'type' => 'list', 'label' => 'Keunggulan',
                    'fields' => ['title' => ['type' => 'text', 'label' => 'Judul'], 'text' => ['type' => 'text', 'label' => 'Keterangan']],
                    'default' => [
                        ['title' => 'Fully Furnished', 'text' => 'Fully furnished saat serah terima (Januari 2028)'],
                        ['title' => 'Leasehold 28 Tahun', 'text' => 'Kepastian hukum jangka panjang'],
                        ['title' => '5 Menit ke Pantai Kuta', 'text' => 'Jantung pariwisata Bali'],
                        ['title' => '31 Unit Fase 1', 'text' => 'Dari total 3 fase pembangunan'],
                    ],
                ],
            ],
        ],

        'location' => [
            'label' => 'Lokasi',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Lokasi Strategis'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Jl. Kubu Anyar, Kuta — Bali'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Terletak di jantung kota Kuta, dikelilingi akses mudah ke bandara, pantai, mal, rumah sakit, sekolah internasional, dan pusat kuliner.'],
                'center' => ['type' => 'text', 'label' => 'Titik Bale Haven di peta (lat,lng atau nama tempat)', 'default' => '-8.7288563,115.1730913'],
                'maps_url' => ['type' => 'url', 'label' => 'Link Google Maps', 'default' => 'https://maps.app.goo.gl/1VTQYH5MEnhF7f588'],
                'places' => [
                    'type' => 'list', 'label' => 'Titik terdekat',
                    'fields' => [
                        'name' => ['type' => 'text', 'label' => 'Tempat'],
                        'time' => ['type' => 'text', 'label' => 'Waktu tempuh'],
                        'query' => ['type' => 'text', 'label' => 'Pencarian di Google Maps (kosongkan jika tidak perlu pin)'],
                    ],
                    'default' => [
                        ['name' => 'Bandara Internasional Ngurah Rai', 'time' => '10 Menit', 'query' => 'Ngurah Rai International Airport'],
                        ['name' => 'Pantai Kuta', 'time' => '5 Menit', 'query' => 'Kuta Beach, Bali'],
                        ['name' => 'Beachwalk Mall', 'time' => '10 Menit', 'query' => 'Beachwalk Shopping Center, Kuta'],
                        ['name' => 'Discovery Mall', 'time' => '7 Menit', 'query' => 'Discovery Shopping Mall, Kuta'],
                        ['name' => 'BIMC Hospital', 'time' => '8 Menit', 'query' => 'BIMC Hospital Kuta'],
                        ['name' => 'Sekolah Internasional', 'time' => '15 Menit', 'query' => ''],
                        ['name' => 'Kafe & Restoran', 'time' => '3 Menit', 'query' => ''],
                        ['name' => 'Legian', 'time' => '8 Menit', 'query' => 'Legian, Bali'],
                        ['name' => 'Seminyak', 'time' => '20 Menit', 'query' => 'Seminyak, Bali'],
                        ['name' => 'Jimbaran', 'time' => '20 Menit', 'query' => 'Jimbaran, Bali'],
                    ],
                ],
            ],
        ],

        'leasehold' => [
            'label' => 'Leasehold & Jaminan',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Leasehold & Investment Overview'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Investasi Leasehold 28 Tahun — Bukan Freehold, Bukan Sewa Bulanan'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Skema leasehold memberikan hak pakai penuh atas unit selama 28 tahun sejak serah terima, dengan modal awal yang jauh lebih efisien dibanding freehold. Setelah masa leasehold berakhir, ketentuan perpanjangan atau opsi lain mengikuti perjanjian Notariil yang akan dijelaskan notaris pada saat akad.'],
                'big' => ['type' => 'text', 'label' => 'Angka besar', 'default' => '8%'],
                'g_title' => ['type' => 'text', 'label' => 'Judul kotak jaminan', 'default' => 'Rental Guarantee 8% — 12 Bulan Pertama Setelah Serah Terima'],
                'g_text' => ['type' => 'textarea', 'label' => 'Isi kotak jaminan', 'default' => 'Berlaku untuk 12 bulan pertama setelah serah terima unit (2028). Bentuknya jaminan minimum pendapatan sewa bersih: apabila pendapatan bersih pemilik berada di bawah 8% dari harga unit, PT Kizuna Jepang Indonesia menutup kekurangannya. Mulai Tahun ke-2 dan seterusnya, pendapatan bersifat estimasi berdasarkan simulasi 4 skenario okupansi resmi — tidak dijamin. Syarat & ketentuan lengkap mengikuti perjanjian Notariil.'],
                'note' => ['type' => 'textarea', 'label' => 'Catatan', 'default' => 'Catatan: proyeksi pendapatan sewa bersifat estimasi dan berbeda dengan jaminan pendapatan. Perhitungan belum memasukkan pajak, biaya notaris, dan biaya transaksi lain.'],
            ],
        ],

        'units' => [
            'label' => 'Halaman Unit & Harga',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Produk & Tipe Unit'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Pilih Tipe Unit Anda'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Studio (22,5 m² & 30 m²) ideal untuk estimasi pendapatan sewa bersih. Tipe 1 Bedroom (52,5 m² & 60 m²) menggabungkan kenyamanan hunian pribadi dengan potensi penyewaan.'],
                'cta' => ['type' => 'text', 'label' => 'Tombol di kartu', 'default' => 'Terima Price List & Simulasi Pendapatan Bersih'],
                'page_cta' => ['type' => 'text', 'label' => 'Tombol ke halaman unit di beranda', 'default' => 'Lihat Unit & Harga'],
                'show_stock' => ['type' => 'checkbox', 'label' => 'Tampilkan sisa unit, booking & kontrak', 'default' => 1],
            ],
        ],

        'payment' => [
            'label' => 'Skema Pembayaran',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Payment Plan'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Skema Pembayaran'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Booking fee Rp10.000.000 (termasuk dalam harga jual). Jadwal pembayaran pasti: bulan berikutnya 30% dari harga unit dikurangi booking fee, termin 40% pada Mei 2027, dan pelunasan 30% pada Januari 2028.'],
                'booking_fee' => ['type' => 'number', 'label' => 'Booking fee (Rp)', 'default' => 10000000],
                'pct1' => ['type' => 'number', 'label' => 'Tahap 2 — % harga (dikurangi booking fee)', 'default' => 30],
                'pct2' => ['type' => 'number', 'label' => 'Tahap 3 — % harga', 'default' => 40],
                'pct3' => ['type' => 'number', 'label' => 'Tahap 4 — % harga (pelunasan)', 'default' => 30],
                'when2' => ['type' => 'text', 'label' => 'Waktu tahap 2', 'default' => 'Bulan Berikutnya'],
                'when3' => ['type' => 'text', 'label' => 'Waktu tahap 3', 'default' => 'Mei 2027'],
                'when4' => ['type' => 'text', 'label' => 'Waktu tahap 4', 'default' => 'Januari 2028'],
                'description1' => ['type' => 'text', 'label' => 'Keterangan booking fee', 'default' => 'Termasuk dalam harga jual'],
                'description2' => ['type' => 'text', 'label' => 'Keterangan tahap 2', 'default' => 'Dikurangi booking fee'],
                'description3' => ['type' => 'text', 'label' => 'Keterangan tahap 3', 'default' => 'Termin pembangunan'],
                'description4' => ['type' => 'text', 'label' => 'Keterangan tahap 4', 'default' => 'Pelunasan, serah terima'],
                'note' => ['type' => 'textarea', 'label' => 'Catatan kalkulator', 'default' => 'Simulasi ini untuk ilustrasi dan dapat berbeda dari skema akhir. Ketentuan pajak, biaya notaris, biaya keterlambatan konstruksi, dan prosedur pembatalan akan dijelaskan dalam perjanjian Notariil.'],
            ],
        ],

        'progress' => [
            'label' => 'Progres Pembangunan',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Construction Progress'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Progres Pembangunan'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Prosesi Ngeruwak — upacara adat Bali sebagai permohonan izin dan keselamatan sebelum pembangunan dimulai — telah dilaksanakan pada 23 November 2026. PBG (Persetujuan Bangunan Gedung) No. SK-PBG-510301-21102026-004 telah terbit.'],
                'steps' => [
                    'type' => 'list', 'label' => 'Tahapan',
                    'fields' => [
                        'title' => ['type' => 'text', 'label' => 'Tahap'],
                        'text' => ['type' => 'text', 'label' => 'Keterangan'],
                        'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['done' => 'Selesai', 'active' => 'Sedang berjalan', 'next' => 'Berikutnya']],
                    ],
                    'default' => [
                        ['title' => 'Prosesi Ngeruwak', 'text' => '23 November 2026 — selesai', 'status' => 'done'],
                        ['title' => 'PBG Terbit', 'text' => 'Izin bangunan resmi — selesai', 'status' => 'done'],
                        ['title' => 'Pondasi & Struktur', 'text' => 'Sedang berjalan', 'status' => 'active'],
                        ['title' => 'Interior & MEP', 'text' => 'Tahap berikutnya', 'status' => 'next'],
                        ['title' => 'Furnitur & Serah Terima', 'text' => 'Tahap akhir', 'status' => 'next'],
                    ],
                ],
                'note' => ['type' => 'text', 'label' => 'Catatan', 'default' => 'Pembaruan progres (foto, video drone, rencana vs aktual) akan diperbarui secara berkala oleh tim Bale Haven.'],
                'photos' => [
                    'type' => 'list', 'label' => 'Foto dokumentasi',
                    'fields' => ['image' => ['type' => 'image', 'label' => 'Foto'], 'alt' => ['type' => 'text', 'label' => 'Keterangan']],
                    'default' => [
                        ['image' => 'uploads/site/ngeruwak-1.jpg', 'alt' => 'Dokumentasi Prosesi Ngeruwak 1'],
                        ['image' => 'uploads/site/ngeruwak-2.jpg', 'alt' => 'Dokumentasi Prosesi Ngeruwak 2'],
                        ['image' => 'uploads/site/ngeruwak-3.jpg', 'alt' => 'Dokumentasi Prosesi Ngeruwak 3'],
                        ['image' => 'uploads/site/ngeruwak-4.jpg', 'alt' => 'Dokumentasi Prosesi Ngeruwak 4'],
                    ],
                ],
            ],
        ],

        'facilities' => [
            'label' => 'Fasilitas',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Fasilitas Premium'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Fasilitas untuk Penghuni & Penyewa'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Swimming pool tersedia pada Fase 1 dan gratis digunakan oleh penghuni. Coffee shop, studio gym, laundry room, dan meeting room direncanakan hadir pada Fase 2 untuk menunjang kebutuhan dan aktivitas penghuni Bale Haven.'],
                'image' => ['type' => 'image', 'label' => 'Foto utama', 'default' => 'uploads/site/fasilitas.jpg'],
                'items' => [
                    'type' => 'list', 'label' => 'Daftar fasilitas',
                    'fields' => [
                        'name' => ['type' => 'text', 'label' => 'Nama'],
                        'phase' => ['type' => 'text', 'label' => 'Fase / status'],
                        'image' => ['type' => 'image', 'label' => 'Foto'],
                    ],
                    'default' => [
                        ['name' => 'Swimming Pool', 'phase' => 'Fase 1', 'image' => 'uploads/site/fas-pool.jpg'],
                        ['name' => 'Coffee Shop', 'phase' => 'Fase 2 (rencana)', 'image' => 'uploads/site/fas-coffee.jpg'],
                        ['name' => 'Studio Gym', 'phase' => 'Fase 2 (rencana)', 'image' => 'uploads/site/fas-gym.jpg'],
                        ['name' => 'Laundry Room', 'phase' => 'Fase 2 (rencana)', 'image' => 'uploads/site/fas-laundry.jpg'],
                        ['name' => 'Meeting Room', 'phase' => 'Fase 2 (rencana)', 'image' => 'uploads/site/fas-meeting.jpg'],
                    ],
                ],
            ],
        ],

        'floorplan' => [
            'label' => 'Denah',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Floor Plan'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Denah per Lantai'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Susunan unit Fase 1 pada Lantai 2, Lantai 3, dan Lantai 5.'],
                'plans' => [
                    'type' => 'list', 'label' => 'Denah',
                    'fields' => ['name' => ['type' => 'text', 'label' => 'Nama tab'], 'image' => ['type' => 'image', 'label' => 'Gambar denah']],
                    'default' => [
                        ['name' => 'Lantai 2', 'image' => 'uploads/site/denah-lt2.jpg'],
                        ['name' => 'Lantai 3', 'image' => 'uploads/site/denah-lt3.jpg'],
                        ['name' => 'Lantai 5', 'image' => 'uploads/site/denah-lt5.jpg'],
                    ],
                ],
            ],
        ],

        'gallery' => [
            'label' => 'Galeri & Video',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Interior Gallery'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Render 3D Interior — Tower A'],
                'items' => [
                    'type' => 'list', 'label' => 'Foto / render',
                    'fields' => ['image' => ['type' => 'image', 'label' => 'Gambar'], 'title' => ['type' => 'text', 'label' => 'Keterangan']],
                    'default' => [
                        ['image' => 'uploads/site/int-living.jpg', 'title' => 'Living Room — Tower A 1BR'],
                        ['image' => 'uploads/site/int-bedroom-1.jpg', 'title' => 'Bedroom — Tower A 1BR (Tampak 1)'],
                        ['image' => 'uploads/site/int-bedroom-2.jpg', 'title' => 'Bedroom — Tower A 1BR (Tampak 2)'],
                        ['image' => 'uploads/site/int-dapur.jpg', 'title' => 'Dapur & Ruang Makan — Tower A 1BR'],
                        ['image' => 'uploads/site/int-kamar-mandi.jpg', 'title' => 'Kamar Mandi — Tower A 1BR'],
                        ['image' => 'uploads/site/int-studio.jpg', 'title' => 'Dapur, Makan & Ruang Tamu — Studio'],
                    ],
                ],
                'note' => ['type' => 'textarea', 'label' => 'Catatan', 'default' => 'Furnitur dan dekorasi pada render adalah gambaran visual interior. Barang yang termasuk dalam harga jual mengikuti daftar spesifikasi resmi dari tim Sales.'],
                'v_eyebrow' => ['type' => 'text', 'label' => 'Video — label kecil', 'default' => 'Interior Gallery & 3D Tour'],
                'v_title' => ['type' => 'text', 'label' => 'Video — judul', 'default' => 'Video Tur 3D — Fasad & Unit'],
                'v_text' => ['type' => 'text', 'label' => 'Video — teks', 'default' => 'Pilih salah satu video di bawah untuk memutar tur 3D.'],
                'videos' => [
                    'type' => 'list', 'label' => 'Video (link Google Drive / YouTube)',
                    'fields' => ['title' => ['type' => 'text', 'label' => 'Judul'], 'url' => ['type' => 'url', 'label' => 'Link video']],
                    'default' => [
                        ['title' => '3D Tur Fasad Bale Haven', 'url' => 'https://drive.google.com/file/d/1fYo8h7tekuZs4h1x1_3_qEO0X9JMscUq/view'],
                        ['title' => 'Tur Unit — Studio (22,5 & 30 m²)', 'url' => 'https://drive.google.com/file/d/1NQJRFwpx0JyDSW2uop10_URJ8wL5gLFN/view'],
                        ['title' => 'Tur Unit — 1 Bedroom (52,5 & 60 m²)', 'url' => 'https://drive.google.com/file/d/1hSvcefVZst2DPz9fWxELaUCdo4VQz9_s/view'],
                    ],
                ],
            ],
        ],

        'roi' => [
            'label' => 'Kalkulator ROI',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'ROI & BEP Calculator'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Simulasi Investasi — Net Yield & BEP, Leasehold 28 Tahun'],
                'unit_label' => ['type' => 'text', 'label' => 'Label pilihan unit', 'default' => 'Tipe unit'],
                'floor_label' => ['type' => 'text', 'label' => 'Label pilihan lantai', 'default' => 'Lantai'],
                'occupancy_label' => ['type' => 'text', 'label' => 'Label okupansi', 'default' => 'Okupansi'],
                'price_label' => ['type' => 'text', 'label' => 'Label harga unit', 'default' => 'Harga unit'],
                'month_label' => ['type' => 'text', 'label' => 'Label pendapatan bulanan', 'default' => 'Pendapatan bersih / bulan'],
                'yield_label' => ['type' => 'text', 'label' => 'Label yield', 'default' => 'Yield bersih efektif'],
                'year_label' => ['type' => 'text', 'label' => 'Label pendapatan tahunan', 'default' => 'Pendapatan bersih / tahun'],
                'bep_label' => ['type' => 'text', 'label' => 'Label BEP', 'default' => 'Break-even point'],
                'guarantee_pct' => ['type' => 'number', 'label' => 'Jaminan sewa tahun pertama (%)', 'default' => 8],
                'lease_years' => ['type' => 'number', 'label' => 'Masa leasehold (tahun)', 'default' => 28],
                'note' => ['type' => 'textarea', 'label' => 'Catatan perhitungan', 'default' => 'Catatan Perhitungan — Sudah termasuk opex pengelolaan (biaya manajemen), biaya layanan (service charge), dan dana cadangan (sinking fund); termasuk pajak PB1 diluar Pph. *Tahun pertama dijamin oleh Rental Guarantee 8% dari harga unit; rincian Tahun ke-2 dan seterusnya di atas adalah estimasi/simulasi berdasarkan lampiran resmi okupansi 65–85%, bukan jaminan.'],
                'matrix_title' => ['type' => 'text', 'label' => 'Judul matriks', 'default' => 'Matriks Estimasi Pendapatan Bersih/Tahun — Tipe Unit × Skenario Okupansi'],
                'matrix_note' => ['type' => 'textarea', 'label' => 'Catatan matriks', 'default' => 'Estimasi/simulasi Tahun ke-2 dan seterusnya, bukan jaminan — okupansi 65–85%. Sudah termasuk opex pengelolaan (biaya manajemen), biaya layanan (service charge), dan dana cadangan (sinking fund); termasuk pajak PB1 diluar Pph.'],
                'empty' => ['type' => 'textarea', 'label' => 'Pesan jika data ROI belum tersedia', 'default' => 'Data simulasi ROI belum tersedia. Silakan hubungi kami untuk informasi lebih lanjut.'],
            ],
        ],

        'market' => [
            'label' => 'Potensi Pasar',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Kuta Market Potential'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Potensi Pasar Sewa di Kuta'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Kuta merupakan salah satu pusat pariwisata dengan permintaan akomodasi tertinggi di Bali, didukung tingkat hunian yang konsisten tinggi di kawasan Kuta–Seminyak–Canggu.'],
                'stat' => ['type' => 'text', 'label' => 'Angka', 'default' => '1–5 Km'],
                'stat_label' => ['type' => 'text', 'label' => 'Keterangan angka', 'default' => 'Jarak ke titik wisata utama Kuta'],
                'note' => ['type' => 'textarea', 'label' => 'Catatan', 'default' => 'Catatan: proyeksi pendapatan sewa pada kalkulator ROI & BEP tidak didasarkan pada klaim tingkat hunian atau kenaikan nilai properti kawasan ini, melainkan pada asumsi tarif dan okupansi resmi.'],
            ],
        ],

        'developer' => [
            'label' => 'Developer',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Developer Profile & Legalitas'],
                'title' => ['type' => 'text', 'label' => 'Nama developer', 'default' => 'PT Kizuna Jepang Indonesia'],
                'text' => ['type' => 'textarea', 'label' => 'Profil', 'default' => 'PT Kizuna Jepang Indonesia adalah developer asal Jepang yang berfokus pada pengembangan dan pengelolaan properti di Bali, dengan standar kualitas konstruksi dan layanan purna jual yang konsisten.'],
                'logo' => ['type' => 'image', 'label' => 'Logo developer', 'default' => 'uploads/site/kizuna-logo.png'],
                'office' => ['type' => 'image', 'label' => 'Foto kantor', 'default' => 'uploads/site/kizuna-kantor.jpg'],
                'website' => ['type' => 'url', 'label' => 'Website developer', 'default' => 'https://www.kizunajepang.com'],
                'founder_photo' => ['type' => 'image', 'label' => 'Foto founder', 'default' => ''],
                'founder_name' => ['type' => 'text', 'label' => 'Nama founder', 'default' => ''],
                'founder_message' => ['type' => 'textarea', 'label' => 'Pesan founder (disetujui)', 'default' => ''],
                'owner_name' => ['type' => 'text', 'label' => 'Nama pemilik (izin publikasi)', 'default' => ''],
                'testimonial' => ['type' => 'textarea', 'label' => 'Testimoni pemilik (disetujui)', 'default' => ''],
                'portfolio' => [
                    'type' => 'list', 'label' => 'Portofolio proyek',
                    'fields' => [
                        'name' => ['type' => 'text', 'label' => 'Nama proyek'],
                        'desc' => ['type' => 'text', 'label' => 'Lokasi / keterangan'],
                        'url' => ['type' => 'url', 'label' => 'Link'],
                        'photo1' => ['type' => 'image', 'label' => 'Foto 1 (utama)'],
                        'photo2' => ['type' => 'image', 'label' => 'Foto 2'],
                        'photo3' => ['type' => 'image', 'label' => 'Foto 3'],
                        'photo4' => ['type' => 'image', 'label' => 'Foto 4'],
                        'photo5' => ['type' => 'image', 'label' => 'Foto 5'],
                        'photo6' => ['type' => 'image', 'label' => 'Foto 6'],
                    ],
                    'default' => [
                        ['name' => 'SORA Residence Renon', 'desc' => 'Renon, Denpasar, Bali', 'url' => 'https://www.soraresidencerenon.com'],
                        ['name' => 'SORA Residence Sanur', 'desc' => 'Sanur, Denpasar, Bali - 36 furnished studio units', 'url' => 'https://www.soraresidencesanur.com'],
                    ],
                ],
                'note' => ['type' => 'textarea', 'label' => 'Catatan legal', 'default' => 'PBG (Persetujuan Bangunan Gedung) telah terbit. Informasi Perjanjian Notariil, notaris, dan hak pelanggan akan dijelaskan lengkap oleh tim legal sebelum proses akad.'],
                'address' => ['type' => 'text', 'label' => 'Alamat kantor', 'default' => 'Jl. Tukad Batanghari No.3 Lantai 2, Panjer, Denpasar Selatan, Kota Denpasar, Bali'],
                'address_url' => ['type' => 'url', 'label' => 'Link peta kantor', 'default' => 'https://maps.app.goo.gl/uVUVmoZQNkUtEMnU8'],
            ],
        ],

        'management' => [
            'label' => 'Property Management',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Property Management'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Auto-Pilot Investment'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Unit Anda dikelola sepenuhnya oleh professional hospitality management. Pencarian penyewa, maintenance, keamanan, pembayaran sewa, hingga laporan bulanan — semua berjalan otomatis tanpa Anda harus turun tangan.'],
                'items' => [
                    'type' => 'list', 'label' => 'Poin layanan',
                    'fields' => ['title' => ['type' => 'text', 'label' => 'Judul'], 'text' => ['type' => 'text', 'label' => 'Keterangan']],
                    'default' => [
                        ['title' => 'Bebas Repot', 'text' => 'Operasional dikelola tim profesional'],
                        ['title' => 'Laporan Bulanan', 'text' => 'Transparansi pendapatan sewa'],
                        ['title' => 'Keamanan 24 Jam', 'text' => 'Pengelolaan dan keamanan unit'],
                        ['title' => 'Pencarian Penyewa', 'text' => 'Dikelola tim hospitality'],
                    ],
                ],
                'note' => ['type' => 'text', 'label' => 'Catatan', 'default' => 'Entitas pengelola (SPV/manajemen operasional): PT Kizuna Jepang Indonesia.'],
            ],
        ],

        'inquiry' => [
            'label' => 'Halaman Hubungi Kami',
            'fields' => [
                'eyebrow' => ['type' => 'text', 'label' => 'Label kecil', 'default' => 'Inquiry'],
                'title' => ['type' => 'text', 'label' => 'Judul', 'default' => 'Dapatkan Price List, Denah & Simulasi Lengkap'],
                'text' => ['type' => 'textarea', 'label' => 'Teks', 'default' => 'Isi formulir singkat ini untuk menerima price list resmi, denah unit, simulasi pembayaran, dan progres terbaru langsung dari tim Sales kami.'],
                'name_label' => ['type' => 'text', 'label' => 'Label nama', 'default' => 'Nama Lengkap'],
                'whatsapp_label' => ['type' => 'text', 'label' => 'Label WhatsApp', 'default' => 'Nomor WhatsApp'],
                'purpose_label' => ['type' => 'text', 'label' => 'Label tujuan pembelian', 'default' => 'Tujuan Pembelian'],
                'unit_label' => ['type' => 'text', 'label' => 'Label pilihan unit', 'default' => 'Tipe Unit'],
                'unit_placeholder' => ['type' => 'text', 'label' => 'Petunjuk pilihan unit', 'default' => 'Pilih tipe unit'],
                'budget_label' => ['type' => 'text', 'label' => 'Label anggaran', 'default' => 'Kisaran Anggaran'],
                'timeline_label' => ['type' => 'text', 'label' => 'Label rencana pembelian', 'default' => 'Rencana Waktu Pembelian'],
                'purposes' => [
                    'type' => 'list', 'label' => 'Pilihan tujuan pembelian (minimal satu)',
                    'fields' => ['label' => ['type' => 'text', 'label' => 'Pilihan (maks. 40 karakter)']],
                    'default' => array_map(fn ($value) => ['label' => $value], Lead::PURPOSES),
                ],
                'budgets' => [
                    'type' => 'list', 'label' => 'Pilihan kisaran anggaran',
                    'fields' => ['label' => ['type' => 'text', 'label' => 'Pilihan (maks. 40 karakter)']],
                    'default' => array_map(fn ($value) => ['label' => $value], Lead::BUDGETS),
                ],
                'timelines' => [
                    'type' => 'list', 'label' => 'Pilihan rencana waktu pembelian',
                    'fields' => ['label' => ['type' => 'text', 'label' => 'Pilihan (maks. 20 karakter)']],
                    'default' => array_map(fn ($value) => ['label' => $value], Lead::TIMELINES),
                ],
                'consent' => ['type' => 'text', 'label' => 'Teks persetujuan', 'default' => 'Saya menyetujui data yang dikirimkan digunakan oleh tim Sales Bale Haven untuk menghubungi dan menindaklanjuti keperluan investasi ini.'],
                'button' => ['type' => 'text', 'label' => 'Teks tombol kirim', 'default' => 'Kirim & Lanjut ke WhatsApp'],
                'privacy_note' => ['type' => 'text', 'label' => 'Catatan di bawah tombol', 'default' => 'Data Anda hanya digunakan untuk menghubungi Anda terkait Bale Haven.'],
                'thanks' => ['type' => 'textarea', 'label' => 'Pesan halaman terima kasih', 'default' => 'Permintaan Anda sudah kami terima. Tim kami akan menghubungi Anda melalui WhatsApp dalam 15 menit pada jam kerja.'],
            ],
        ],

        'contact' => [
            'label' => 'Kontak & Footer',
            'fields' => [
                'wa' => ['type' => 'text', 'label' => 'Nomor WhatsApp (format 62…, tanpa +)', 'default' => '6281803099957'],
                'wa_label' => ['type' => 'text', 'label' => 'Nomor tampilan', 'default' => '+62 818-0309-9957'],
                'email' => ['type' => 'text', 'label' => 'Email', 'default' => 'info@balehaven.com'],
                'address' => ['type' => 'text', 'label' => 'Alamat proyek', 'default' => 'Jl. Kubu Anyar, Kuta, Bali'],
                'hours' => ['type' => 'text', 'label' => 'Jam layanan', 'default' => 'Senin–Minggu, 09.00–21.00 WITA'],
                'instagram' => ['type' => 'url', 'label' => 'Instagram', 'default' => 'https://www.instagram.com/balehaven/'],
                'facebook' => ['type' => 'url', 'label' => 'Facebook', 'default' => 'https://www.facebook.com/balehavenapartment.kuta/'],
                'linkedin' => ['type' => 'url', 'label' => 'LinkedIn', 'default' => 'https://www.linkedin.com/company/balehaven/'],
                'youtube' => ['type' => 'url', 'label' => 'YouTube', 'default' => 'https://www.youtube.com/@bale-haven'],
                'tiktok' => ['type' => 'url', 'label' => 'TikTok', 'default' => 'https://www.tiktok.com/@balehaven'],
                'about' => ['type' => 'textarea', 'label' => 'Teks tentang di footer', 'default' => 'Investasi apartemen leasehold 28 tahun di jantung Kuta, Bali. Dikembangkan oleh PT Kizuna Jepang Indonesia.'],
                'copyright' => ['type' => 'text', 'label' => 'Hak cipta', 'default' => 'Bale Haven of Kuta — PT Kizuna Jepang Indonesia. Seluruh hak cipta dilindungi.'],
                'disclaimer' => ['type' => 'text', 'label' => 'Disclaimer', 'default' => 'Gambar & render bersifat ilustrasi. Angka investasi adalah estimasi, bukan jaminan hasil, kecuali jaminan sewa 8% selama 12 bulan pertama sesuai perjanjian Notariil.'],
            ],
        ],
        ...$faqGroups,
    ],
];
