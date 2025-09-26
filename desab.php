<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Girimekar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Dropdown Desktop */
        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background: white;
            min-width: 200px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border-radius: 0.375rem;
            overflow: hidden;
            z-index: 1000;
        }

        .dropdown-menu a {
            display: block;
            padding: 12px 16px;
            border-bottom: 1px solid #f1f1f1;
            color: #333;
        }

        .dropdown-menu a:hover {
            background: #f1f1f1;
            color: #0d9488;
        }

        /* Mobile Menu */
        .mobile-menu-items {
            display: none;
            background: #0d9488;
            position: absolute;
            width: 100%;
            left: 0;
            top: 100%;
            z-index: 1000;
        }

        .mobile-menu-items.active {
            display: block;
        }

        .mobile-menu-items a {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
        }

        .mobile-submenu {
            display: none;
            background: #0d9488;
            padding-left: 20px;
        }

        .mobile-submenu.active {
            display: block;
        }

        /* Animasi */
        .submenu-toggle i {
            transition: transform 0.3s;
        }

        .submenu-toggle.active i {
            transform: rotate(180deg);
        }

        /* Efek transisi fade */
        .fade {
            opacity: 0;
            transition: opacity 0.7s ease-in-out;
        }

        .fade.active {
            opacity: 1;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">

    <!-- HEADER -->
    <header class="relative">
        <img src="https://source.unsplash.com/1600x400/?village,mountain" class="w-full h-60 object-cover"
            alt="Banner Desa">
        <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center text-white">
            <h1 class="text-3xl font-bold">Desa Girimekar</h1>
            <p class="text-sm">Kec. Cilengkrang, Kab. Bandung, Provinsi Jawa Barat</p>
        </div>
    </header>

    <!-- NAVBAR -->
    <nav class="bg-teal-600 text-white sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center px-4 py-3">
            <!-- Desktop Menu -->
            <ul class="desktop-menu hidden md:flex flex-wrap gap-x-6 gap-y-2 justify-start">
                <li>
                    <a href="#" class="hover:underline">Beranda</a>
                </li>
                <li class="dropdown relative">
                    <a href="#" class="hover:underline flex items-center">Profil Desa <i
                            class="fas fa-chevron-down ml-1 text-xs"></i></a>
                    <div class="dropdown-menu">
                        <a href="#">Sejarah Desa</a>
                        <a href="#">Visi & Misi</a>
                        <a href="#">Demografi</a>
                        <a href="#">Potensi Desa</a>
                    </div>
                </li>
                <li class="dropdown relative">
                    <a href="#" class="hover:underline flex items-center">Pemerintahan <i
                            class="fas fa-chevron-down ml-1 text-xs"></i></a>
                    <div class="dropdown-menu">
                        <a href="#">Struktur Organisasi</a>
                        <a href="#">Perangkat Desa</a>
                        <a href="#">Badan Permusyawaratan Desa</a>
                        <a href="#">Laporan Kinerja</a>
                    </div>
                </li>
                <li class="dropdown relative">
                    <a href="#" class="hover:underline flex items-center">Lembaga <i
                            class="fas fa-chevron-down ml-1 text-xs"></i></a>
                    <div class="dropdown-menu">
                        <a href="#">LPMD</a>
                        <a href="#">PKK</a>
                        <a href="#">Karang Taruna</a>
                        <a href="#">BUMDes</a>
                    </div>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>
                <li>
                    <a href="#" class="hover:underline">Kontak</a>
                </li>

            </ul>

            <!-- Mobile Menu -->
            <div class="md:hidden">
                <button id="menuToggle" class="text-white focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div id="mobileMenuItems" class="mobile-menu-items">
                    <a href="#">Beranda</a>

                    <a href="#" class="submenu-toggle" onclick="toggleSubmenu(event, 'profil')">
                        Profil Desa <i class="fas fa-chevron-down"></i>
                    </a>
                    <div id="profil" class="mobile-submenu">
                        <a href="#">Sejarah Desa</a>
                        <a href="#">Visi & Misi</a>
                        <a href="#">Demografi</a>
                        <a href="#">Potensi Desa</a>
                    </div>

                    <a href="#" class="submenu-toggle" onclick="toggleSubmenu(event, 'pemerintahan')">
                        Pemerintahan <i class="fas fa-chevron-down"></i>
                    </a>
                    <div id="pemerintahan" class="mobile-submenu">
                        <a href="#">Struktur Organisasi</a>
                        <a href="#">Perangkat Desa</a>
                        <a href="#">BPD</a>
                        <a href="#">Laporan Kinerja</a>
                    </div>

                    <a href="#" class="submenu-toggle" onclick="toggleSubmenu(event, 'lembaga')">
                        Lembaga <i class="fas fa-chevron-down"></i>
                    </a>
                    <div id="lembaga" class="mobile-submenu">
                        <a href="#">LPMD</a>
                        <a href="#">PKK</a>
                        <a href="#">Karang Taruna</a>
                        <a href="#">BUMDes</a>
                    </div>

                    <a href="#">Kontak</a>
                    <a href="#">Kontak</a>
                    <a href="#">Kontak</a>
                    <a href="#">Kontak</a>
                    <a href="#">Kontak</a>
                    <a href="#">Kontak</a>
                    <a href="#">Kontak</a>
                    <a href="#">Kontak</a>
                    <a href="#">Kontak</a>
                    <a href="#">Kontak</a>
                </div>
            </div>


        </div>
    </nav>


    <!-- MAIN CONTENT -->
    <main class="container mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6 px-4">
        <!-- KONTEN UTAMA -->
        <section class="lg:col-span-2 space-y-6">
            <!-- PROGRAM UNGGULAN -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-bold mb-4">Informasi</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- Card 1 -->
                    <div class="p-4 border rounded-lg hover:shadow-md transition">
                        <h3 class="font-semibold text-teal-700">Informasi Layanan</h3>
                        <p class="text-sm text-gray-600">Portal terintegrasi untuk pengelolaan data Jawa Barat.</p>
                        <a href="#" class="text-teal-600 text-sm font-medium mt-2 inline-block">Selengkapnya →</a>
                    </div>

                    <!-- Card 2 -->
                    <div class="p-4 border rounded-lg hover:shadow-md transition">
                        <h3 class="font-semibold text-teal-700">Portal Jabarprov.go.id</h3>
                        <p class="text-sm text-gray-600">Portal informasi resmi Jawa Barat.</p>
                        <a href="#" class="text-teal-600 text-sm font-medium mt-2 inline-block">Selengkapnya →</a>
                    </div>

                    <!-- Card 3 -->
                    <div class="p-4 border rounded-lg hover:shadow-md transition">
                        <h3 class="font-semibold text-teal-700">Sapawarga</h3>
                        <p class="text-sm text-gray-600">Aplikasi layanan publik digital terintegrasi Jawa Barat.</p>
                        <a href="#" class="text-teal-600 text-sm font-medium mt-2 inline-block">Selengkapnya →</a>
                    </div>

                    <!-- Card 4 -->
                    <div class="p-4 border rounded-lg hover:shadow-md transition">
                        <h3 class="font-semibold text-teal-700">Desa Digital</h3>
                        <p class="text-sm text-gray-600">Mengurangi kesenjangan digital di desa-desa Jawa Barat.</p>
                        <a href="#" class="text-teal-600 text-sm font-medium mt-2 inline-block">Selengkapnya →</a>
                    </div>

                </div>
            </div>

            <!-- SLIDER BANNER -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="relative aspect-video" id="bannerSlider">
                    <div class="slides">
                        <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg"
                            class="w-full h-full object-cover" alt="Banner 1">
                        <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg"
                            class="w-full h-full object-cover hidden" alt="Banner 2">
                        <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg"
                            class="w-full h-full object-cover hidden" alt="Banner 3">
                    </div>
                    <!-- Tombol -->
                    <button
                        class="prev absolute left-2 top-1/2 -translate-y-1/2 bg-black/50 text-white p-2 rounded-full">&lt;</button>
                    <button
                        class="next absolute right-2 top-1/2 -translate-y-1/2 bg-black/50 text-white p-2 rounded-full">&gt;</button>
                    <!-- Dots -->
                    <div class="dots absolute bottom-3 w-full flex justify-center space-x-2"></div>
                </div>
            </div>


            <!-- SLIDER BERITA -->
            <!-- <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="relative aspect-video" id="newsSlider">
          <div class="slides">
            <div class="w-full h-full relative hidden">
  <a href="berita1.html" class="block w-full h-full">
    <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg" 
         class="w-full h-full object-cover" alt="Berita 1">
    <div class="absolute bottom-0 bg-black/50 text-white w-full p-4">
      <h2 class="text-lg font-bold">Berita 1</h2>
      <p class="text-sm">Deskripsi berita 1 singkat...</p>
    </div>
  </a>
</div>
            <div class="w-full h-full relative hidden">
  <a href="berita1.html" class="block w-full h-full">
    <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg" 
         class="w-full h-full object-cover" alt="Berita 1">
    <div class="absolute bottom-0 bg-black/50 text-white w-full p-4">
      <h2 class="text-lg font-bold">Berita 1</h2>
      <p class="text-sm">Deskripsi berita 1 singkat...</p>
    </div>
  </a>
</div>
            <div class="w-full h-full relative hidden">
  <a href="berita1.html" class="block w-full h-full">
    <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg" 
         class="w-full h-full object-cover" alt="Berita 1">
    <div class="absolute bottom-0 bg-black/50 text-white w-full p-4">
      <h2 class="text-lg font-bold">Berita 1</h2>
      <p class="text-sm">Deskripsi berita 1 singkat...</p>
    </div>
  </a>
</div>
            <div class="w-full h-full relative hidden">
  <a href="berita1.html" class="block w-full h-full">
    <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg" 
         class="w-full h-full object-cover" alt="Berita 1">
    <div class="absolute bottom-0 bg-black/50 text-white w-full p-4">
      <h2 class="text-lg font-bold">Berita 1</h2>
      <p class="text-sm">Deskripsi berita 1 singkat...</p>
    </div>
  </a>
</div>
            <div class="w-full h-full relative hidden">
  <a href="berita1.html" class="block w-full h-full">
    <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg" 
         class="w-full h-full object-cover" alt="Berita 1">
    <div class="absolute bottom-0 bg-black/50 text-white w-full p-4">
      <h2 class="text-lg font-bold">Berita 1</h2>
      <p class="text-sm">Deskripsi berita 1 singkat...</p>
    </div>
  </a>
</div>
          </div>
          <!-- Tombol 
          <button class="prev absolute left-2 top-1/2 -translate-y-1/2 bg-black/50 text-white p-2 rounded-full">&lt;</button>
          <button class="next absolute right-2 top-1/2 -translate-y-1/2 bg-black/50 text-white p-2 rounded-full">&gt;</button>
          <!-- Dots 
          <div class="dots absolute bottom-3 w-full flex justify-center space-x-2"></div>
        </div>
      </div> -->

            <!-- LIST BERITA -->
             
            <div class="space-y-4">

<article class="bg-white shadow rounded-lg overflow-hidden">
  <a href="#" class="flex hover:bg-gray-50 transition">
    
    <div class="w-40 bg-gray-200">
      <img src="https://cmskab.devaptika.web.id//storage/posting/1/1757563681WhatsApp%20Image%202025-09-11%20at%2011.06.57.jpeg"
           alt="Thumb"
           class="w-full h-auto rounded-lg">
    </div>
    <!-- Teks -->
    <div class="p-3 flex-1">
      <h3 class="text-base font-semibold text-teal-700">Rasio 4:5 (Instagram Feed)</h3>
      <p class="text-sm text-gray-600">Ukuran portrait standar di feed Instagram (paling optimal).</p>
      <p class="text-xs text-gray-500 mt-1">2 Februari 2025 • Pemerintahan</p>
    </div>
  </a>
</article>

<article class="bg-white shadow rounded-lg overflow-hidden">
  <a href="#" class="flex hover:bg-gray-50 transition">
    
    <div class="w-40 bg-gray-200">
      <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg"
           alt="Thumb"
           class="w-full h-auto rounded-lg">
    </div>
    <!-- Teks -->
    <div class="p-3 flex-1">
      <h3 class="text-base font-semibold text-teal-700">Rasio 4:5 (Instagram Feed)</h3>
      <p class="text-sm text-gray-600">Ukuran portrait standar di feed Instagram (paling optimal).</p>
      <p class="text-xs text-gray-500 mt-1">2 Februari 2025 • Pemerintahan</p>
    </div>
  </a>
</article>
                <article class="bg-white shadow rounded-lg overflow-hidden">
                    <a href="berita1.html" class="flex block hover:bg-gray-50 transition">
                        <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg"
                            class="w-32 h-24 object-cover" alt="Thumb">
                        <div class="p-3">
                            <h3 class="text-base font-semibold text-teal-700">Pelantikan Ketua RW</h3>
                            <p class="text-sm text-gray-600">Musyawarah Desa untuk pelantikan ketua RW masa bakti
                                baru...</p>
                            <p class="text-xs text-gray-500 mt-1">2 Februari 2025 • Pemerintahan</p>
                        </div>
                    </a>
                </article>
                <article class="bg-white shadow rounded-lg overflow-hidden">
                    <a href="berita1.html" class="flex block hover:bg-gray-50 transition">
                        <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg"
                            class="w-32 h-24 object-cover" alt="Thumb">
                        <div class="p-3">
                            <h3 class="text-base font-semibold text-teal-700">Pelantikan Ketua RW</h3>
                            <p class="text-sm text-gray-600">Musyawarah Desa untuk pelantikan ketua RW masa bakti
                                baru...</p>
                            <p class="text-xs text-gray-500 mt-1">2 Februari 2025 • Pemerintahan</p>
                        </div>
                    </a>
                </article>
                <article class="bg-white shadow rounded-lg overflow-hidden">
                    <a href="berita1.html" class="flex block hover:bg-gray-50 transition">
                        <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg"
                            class="w-32 h-24 object-cover" alt="Thumb">
                        <div class="p-3">
                            <h3 class="text-base font-semibold text-teal-700">Pelantikan Ketua RW</h3>
                            <p class="text-sm text-gray-600">Musyawarah Desa untuk pelantikan ketua RW masa bakti
                                baru...</p>
                            <p class="text-xs text-gray-500 mt-1">2 Februari 2025 • Pemerintahan</p>
                        </div>
                    </a>
                </article>
                <article class="bg-white shadow rounded-lg overflow-hidden">
                    <a href="berita1.html" class="flex block hover:bg-gray-50 transition">
                        <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg"
                            class="w-32 h-24 object-cover" alt="Thumb">
                        <div class="p-3">
                            <h3 class="text-base font-semibold text-teal-700">Pelantikan Ketua RW</h3>
                            <p class="text-sm text-gray-600">Musyawarah Desa untuk pelantikan ketua RW masa bakti
                                baru...</p>
                            <p class="text-xs text-gray-500 mt-1">2 Februari 2025 • Pemerintahan</p>
                        </div>
                    </a>
                </article>
                <article class="bg-white shadow rounded-lg overflow-hidden">
                    <a href="berita1.html" class="flex block hover:bg-gray-50 transition">
                        <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg"
                            class="w-32 h-24 object-cover" alt="Thumb">
                        <div class="p-3">
                            <h3 class="text-base font-semibold text-teal-700">Pelantikan Ketua RW</h3>
                            <p class="text-sm text-gray-600">Musyawarah Desa untuk pelantikan ketua RW masa bakti
                                baru...</p>
                            <p class="text-xs text-gray-500 mt-1">2 Februari 2025 • Pemerintahan</p>
                        </div>
                    </a>
                </article>
                <article class="bg-white shadow rounded-lg overflow-hidden">
                    <a href="berita1.html" class="flex block hover:bg-gray-50 transition">
                        <img src="https://hariannusantara.com/wp-content/uploads/2019/06/gambar-pemandangan-alam-hd5.jpg"
                            class="w-32 h-24 object-cover" alt="Thumb">
                        <div class="p-3">
                            <h3 class="text-base font-semibold text-teal-700">Pelantikan Ketua RW</h3>
                            <p class="text-sm text-gray-600">Musyawarah Desa untuk pelantikan ketua RW masa bakti
                                baru...</p>
                            <p class="text-xs text-gray-500 mt-1">2 Februari 2025 • Pemerintahan</p>
                        </div>
                    </a>
                </article>
            </div>
            <!-- Tombol Lihat Semua -->
            <div class="text-right mt-4">
                <a href="semua-berita.html"
                class="inline-block bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow transition">
                Lihat Semua Posting
                </a>
            </div>

            <!-- FAQ Section -->
            <div class="bg-white shadow rounded-lg p-6 mt-6">
                <h2 class="text-xl font-bold mb-4 text-teal-700">FAQ (Pertanyaan yang Sering Diajukan)</h2>
                <div class="space-y-3">

                    <!-- Item 1 -->
                    <div class="border rounded-lg">
                        <button onclick="toggleFaq(this)" class="w-full flex justify-between items-center p-4 text-left font-medium">
                            Apa itu Desa Girimekar?
                            <i class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div class="faq-answer hidden px-4 pb-4 text-sm text-gray-600">
                            Desa Girimekar adalah salah satu desa di Kecamatan Cilengkrang, Kabupaten Bandung, Jawa Barat.
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="border rounded-lg">
                        <button onclick="toggleFaq(this)" class="w-full flex justify-between items-center p-4 text-left font-medium">
                            Bagaimana cara menghubungi pemerintah desa?
                            <i class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div class="faq-answer hidden px-4 pb-4 text-sm text-gray-600">
                            Anda dapat menghubungi kami melalui telepon (022) 1234567 atau email info@desagirimekar.id.
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="border rounded-lg">
                        <button onclick="toggleFaq(this)" class="w-full flex justify-between items-center p-4 text-left font-medium">
                            Apa program unggulan Desa Girimekar?
                            <i class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div class="faq-answer hidden px-4 pb-4 text-sm text-gray-600">
                            Program unggulan meliputi pengembangan desa digital, layanan publik, dan pemberdayaan masyarakat.
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <!-- SIDEBAR -->
        <aside class="space-y-6">
            <!-- Informasi -->
            <div class="bg-white shadow rounded-lg p-4">
                <h4 class="font-bold border-b pb-2 mb-2">LAPOR!</h4>
                <a href="https://lapor.go.id" target="_blank"><img src="https://skpd.aptika.my.id//storage/related/1/1736668548LOGO-LAPOR.webp"
                        class="w-full rounded mt-2"></a>
            </div>
            <!-- Agenda -->
            <div class="bg-white shadow rounded-lg p-4">
                <h4 class="font-bold border-b pb-2 mb-2">Agenda</h4>

                <?php
                // Data dummy agenda
                $agenda = [
                    date("Y-m-d") => [],
                    date("Y-m-d", strtotime("+1 day")) => [
                        [
                            "nama" => "Workshop Literasi Digital",
                            "jam" => "13:00 - 15:00 WIB",
                            "tempat" => "Aula Diskominfo Jabar",
                            "desc" => "Pelatihan literasi digital bagi perangkat desa se-Kabupaten."
                        ]
                    ],
                    date("Y-m-d", strtotime("+2 day")) => [
                        [
                            "nama" => "Sosialisasi Program Smart City",
                            "jam" => "10:00 - 12:00 WIB",
                            "tempat" => "Gedung Serbaguna",
                            "desc" => "Sosialisasi program smart city untuk perangkat kecamatan."
                        ]
                    ]
                ];

                $tanggalList = [
                    "Hari ini" => date("Y-m-d"),
                    "Besok" => date("Y-m-d", strtotime("+1 day")),
                    "Lusa" => date("Y-m-d", strtotime("+2 day")),
                ];
                ?>

                <!-- Tab Header -->
                <div class="flex mb-3 border-b">
                    <?php $i = 0;
                    foreach ($tanggalList as $label => $tgl): ?>
                        <button
                            class="tab-btn px-3 py-1 text-sm <?= $i == 0 ? 'border-b-2 border-blue-500 text-blue-600 font-semibold' : 'text-gray-600' ?>"
                            data-tab="tab<?= $i ?>">
                            <?= $label ?>
                        </button>
                    <?php $i++;
                    endforeach; ?>
                </div>

                <!-- Tab Content -->
                <?php $i = 0;
                foreach ($tanggalList as $label => $tgl): ?>
                    <div id="tab<?= $i ?>" class="tab-content <?= $i == 0 ? '' : 'hidden' ?>">
                        <?php if (!empty($agenda[$tgl])): ?>
                            <?php foreach ($agenda[$tgl] as $ev): ?>
                                <div class="border rounded p-2 bg-gray-50 mb-2">
                                    <p class="font-semibold text-sm"><?= htmlspecialchars($ev["nama"]) ?></p>
                                    <p class="text-xs text-gray-600">⏰ <?= $ev["jam"] ?></p>
                                    <p class="text-xs text-gray-600">📍 <?= $ev["tempat"] ?></p>
                                    <p class="text-xs text-gray-500 italic"><?= $ev["desc"] ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-xs text-gray-500 italic">Tidak ada agenda</p>
                        <?php endif; ?>
                    </div>
                <?php $i++;
                endforeach; ?>
            </div>

            <script>
                // Tab handler
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        // Reset semua tab
                        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('border-b-2', 'border-blue-500', 'text-blue-600', 'font-semibold'));
                        document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));

                        // Aktifkan tab dipilih
                        btn.classList.add('border-b-2', 'border-blue-500', 'text-blue-600', 'font-semibold');
                        document.getElementById(btn.dataset.tab).classList.remove('hidden');
                    });
                });
            </script>

            <!-- GPR Kominfo -->
            <div class="bg-white shadow rounded-lg p-4">
                <h4 class="font-bold border-b pb-2 mb-2">GPR Kominfo</h4>
                <div id="gpr-kominfo-widget-container" class="mt-2"></div>
            </div>
            <!-- SLIDE KARYAWAN -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <h4 class="font-bold border-b pb-2 mb-4 p-4">Profil Karyawan</h4>
                <div class="relative" id="employeeSlider">
                    <div class="slides">

                        <!-- Karyawan 1 -->
                        <div class="text-center px-6 pb-6">
                            <div class="relative group">
                                <img src="https://cibiruwetan.desa.id/desa/upload/user_pict/pamong_1695108432-14-892902.jpg"
                                    alt="Karyawan 1"
                                    class="w-40 h-40 mx-auto rounded-full object-cover shadow">
                                <!-- Overlay Icon IG -->
                                <a href="https://instagram.com/username1" target="_blank"
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center rounded-full transition">
                                    <i class="fab fa-instagram text-white text-3xl"></i>
                                </a>
                            </div>
                            <h3 class="mt-3 font-semibold text-teal-700">Budi Santoso</h3>
                            <p class="text-sm text-gray-500">Kepala Desa</p>
                            <p class="text-xs text-gray-400 mt-1">Berpengalaman lebih dari 10 tahun dalam pelayanan masyarakat.</p>
                        </div>

                        <!-- Karyawan 2 -->
                        <div class="text-center px-6 pb-6 hidden">
                            <div class="relative group">
                                <img src="https://cibiruwetan.desa.id/desa/upload/user_pict/pamong_1695108855-36-717761.jpg"
                                    alt="Karyawan 2"
                                    class="w-40 h-40 mx-auto rounded-full object-cover shadow">
                                <!-- Overlay Icon IG -->
                                <a href="https://instagram.com/username2" target="_blank"
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center rounded-full transition">
                                    <i class="fab fa-instagram text-white text-3xl"></i>
                                </a>
                            </div>
                            <h3 class="mt-3 font-semibold text-teal-700">Siti Aminah</h3>
                            <p class="text-sm text-gray-500">Sekretaris Desa</p>
                            <p class="text-xs text-gray-400 mt-1">Mengelola administrasi dan mendukung kegiatan pemerintahan desa.</p>
                        </div>

                        <!-- Karyawan 3 -->
                        <div class="text-center px-6 pb-6 hidden">
                            <div class="relative group">
                                <img src="https://cibiruwetan.desa.id/desa/upload/user_pict/pamong_1695108432-14-892902.jpg"
                                    alt="Karyawan 3"
                                    class="w-40 h-40 mx-auto rounded-full object-cover shadow">
                                <!-- Overlay Icon IG -->
                                <a href="https://instagram.com/username3" target="_blank"
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center rounded-full transition">
                                    <i class="fab fa-instagram text-white text-3xl"></i>
                                </a>
                            </div>
                            <h3 class="mt-3 font-semibold text-teal-700">Andi Wijaya</h3>
                            <p class="text-sm text-gray-500">Bendahara Desa</p>
                            <p class="text-xs text-gray-400 mt-1">Bertanggung jawab dalam pengelolaan keuangan desa secara transparan.</p>
                        </div>

                    </div>

                    <!-- Tombol navigasi -->
                    <button class="prev absolute left-2 top-1/2 -translate-y-1/2 bg-black/50 text-white p-2 rounded-full">&lt;</button>
                    <button class="next absolute right-2 top-1/2 -translate-y-1/2 bg-black/50 text-white p-2 rounded-full">&gt;</button>
                    <!-- Dots -->
                    <div class="dots absolute bottom-2 w-full flex justify-center space-x-2"></div>
                </div>
            </div>
            <!-- SLIDE SITUS TERKAIT -->
            <div class="bg-white shadow rounded-lg overflow-hidden mt-6">
                <h4 class="font-bold border-b pb-2 mb-4 p-4">Situs Terkait</h4>
                <div class="relative" id="siteSlider">
                    <div class="slides">

                        <!-- Link 1 -->
                        <div class="text-center px-4 pb-4">
                            <a href="https://www.jabarprov.go.id" target="_blank" class="block group">
                                <img src="https://skpd.aptika.my.id//storage/related/1/1738653408jabar.png"
                                    alt="Situs Pemprov Jabar"
                                    class="w-32 h-32 mx-auto object-contain rounded-lg shadow group-hover:opacity-80 transition">
                                <p class="mt-2 text-sm font-medium text-teal-700">Pemprov Jabar</p>
                            </a>
                        </div>

                        <!-- Link 2 -->
                        <div class="text-center px-4 pb-4 hidden">
                            <a href="https://bandungkab.go.id" target="_blank" class="block group">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0a/Lambang_Kabupaten_Bandung.png/800px-Lambang_Kabupaten_Bandung.png"
                                    alt="Kabupaten Bandung"
                                    class="w-32 h-32 mx-auto object-contain rounded-lg shadow group-hover:opacity-80 transition">
                                <p class="mt-2 text-sm font-medium text-teal-700">Kabupaten Bandung</p>
                            </a>
                        </div>

                        <!-- Link 3 -->
                        <div class="text-center px-4 pb-4 hidden">
                            <a href="https://kominfo.go.id" target="_blank" class="block group">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/4/43/Kominfo.png"
                                    alt="Kominfo RI"
                                    class="w-32 h-32 mx-auto object-contain rounded-lg shadow group-hover:opacity-80 transition">
                                <p class="mt-2 text-sm font-medium text-teal-700">Kominfo RI</p>
                            </a>
                        </div>

                    </div>

                    <!-- Tombol navigasi -->
                    <button class="prev absolute left-2 top-1/2 -translate-y-1/2 bg-black/50 text-white p-2 rounded-full">&lt;</button>
                    <button class="next absolute right-2 top-1/2 -translate-y-1/2 bg-black/50 text-white p-2 rounded-full">&gt;</button>
                    <!-- Dots -->
                    <div class="dots absolute bottom-2 w-full flex justify-center space-x-2"></div>
                </div>
            </div>
            <!-- Prakiraan Cuaca Sidebar -->
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="text-lg font-bold mb-3">Prakiraan Cuaca</h2>
                <p class="text-[10px] text-gray-500 mt-2"><a href="https://bmkg.go.id">Sumber : BMKG (Badan Meteorologi, Klimatologi, dan Geofisika)</a></p>
                <?php
                $api_url = "https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=32.04.37.2011";
                $response_body = @file_get_contents($api_url);

                if ($response_body === false) {
                    echo "<p class='text-red-500'>Gagal mengambil data cuaca.</p>";
                } else {
                    $data = json_decode($response_body, true);

                    if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
                        echo "<p class='text-red-500'>Data cuaca tidak valid: " . htmlspecialchars(json_last_error_msg()) . "</p>";
                    } else {
                        if (!empty($data["data"][0]["cuaca"])) {
                            $cuaca_harian = $data["data"][0]["cuaca"];

                            // Ambil daftar tanggal
                            $tanggal_list = [];
                            foreach ($cuaca_harian as $harian) {
                                if (!empty($harian[0]["local_datetime"])) {
                                    $tgl = substr($harian[0]["local_datetime"], 0, 10);
                                    $tanggal_list[] = date("d-m-Y", strtotime($tgl));
                                }
                            }

                            // Mulai Alpine.js wrapper
                            echo '<div x-data="{ tab: 0 }">';

                            // Tombol tab
                            echo '<div class="flex space-x-2 border-b mb-3 overflow-x-auto">';
                            foreach ($tanggal_list as $i => $tgl) {
                                echo "
                <button class='px-3 py-1 text-sm'
                        :class=\"tab===$i ? 'border-b-2 border-blue-600 text-blue-600 font-semibold' : 'text-gray-600'\"
                        @click='tab=$i'>
                    $tgl
                </button>
                ";
                            }
                            echo '</div>';

                            // Konten tab
                            foreach ($cuaca_harian as $i => $harian) {
                                echo "<div x-show='tab===$i' class='grid grid-cols-2 gap-3 mt-3'>";
                                foreach ($harian as $p) {
                                    $jam   = !empty($p["local_datetime"]) ? date("H:i", strtotime($p["local_datetime"])) : "-";
                                    $desc  = htmlspecialchars($p["weather_desc"] ?? "N/A");
                                    $img   = !empty($p["image"]) ? str_replace(" ", "%20", $p["image"]) : "";
                                    $suhu  = htmlspecialchars($p["t"] ?? "N/A");
                                    $hum   = htmlspecialchars($p["hu"] ?? "N/A");
                                    $angin = htmlspecialchars($p["ws"] ?? "N/A");
                                    $arah  = htmlspecialchars($p["wd"] ?? "N/A");

                                    echo "
                    <div class='border rounded-lg p-3 flex items-center space-x-3 bg-gray-50'>
                        " . ($img ? "<img src='$img' alt='$desc' class='w-12 h-12'>" : "") . "
                        <div>
                            <p class='text-sm font-bold'>{$jam} WIB</p>
                            <p class='text-xs text-gray-700'>{$suhu}°C, {$desc}</p>
                            <p class='text-xs text-gray-600'>💧 {$hum}% </p>
                            <p class='text-xs text-gray-600'> 🌬️ {$angin} km/jam {$arah}</p>
                        </div>
                    </div>
                    ";
                                }
                                echo "</div>";
                            }

                            echo '</div>'; // end Alpine.js
                        } else {
                            echo "<p class='text-sm text-gray-500'>Data cuaca tidak tersedia</p>";
                        }
                    }
                }
                ?>
                <script src="https://unpkg.com/alpinejs" defer></script>
            </div>



            <!-- Peta -->
            <div class="bg-white shadow rounded-lg p-4">
                <h4 class="font-bold border-b pb-2 mb-2">Peta Desa</h4> <img
                    src="https://source.unsplash.com/400x200/?map" class="w-full rounded">
            </div>
            <!-- Statistik -->
            <div class="bg-white shadow rounded-lg p-4">
                <h4 class="font-bold border-b pb-2 mb-2">Statistik Penduduk</h4>
                <div class="h-32 flex items-center justify-center text-gray-500 bg-gray-100 rounded">
                    <div class="text-center">
                        <p class="text-sm">Total Penduduk: 5.250</p>
                        <p class="text-sm">Laki-laki: 2.650</p>
                        <p class="text-sm">Perempuan: 2.600</p>
                    </div>
                </div>
            </div>
            <!-- Kontak -->
            <div class="bg-white shadow rounded-lg p-4">
                <h4 class="font-bold border-b pb-2 mb-2">Kontak Kami</h4>
                <div class="space-y-2 text-sm">
                    <p><i class="fas fa-map-marker-alt mr-2 text-teal-600"></i> Jl. Desa Girimekar No. 123</p>
                    <p><i class="fas fa-phone mr-2 text-teal-600"></i> (022) 1234567</p>
                    <p><i class="fas fa-envelope mr-2 text-teal-600"></i> info@desagirimekar.id</p>

                    <!-- Map responsif -->
                    <div class="w-full h-64 rounded overflow-hidden">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.8950586006367!2d107.52395037535881!3d-7.021620292980053!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68ed38e93bc85b%3A0xb46798169edf6ad8!2sDiskominfo%20Kabupaten%20Bandung!5e0!3m2!1sid!2sid!4v1758878304333!5m2!1sid!2sid"
                            class="w-full h-full border-0"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </aside>
    </main> <!-- FOOTER -->
    <footer class="bg-gray-800 text-gray-300 mt-10">
        <div class="container mx-auto px-4 py-6 flex flex-col lg:flex-row justify-between items-center">
            <div class="text-center lg:text-left">
                <p class="font-bold text-lg mb-2">Desa Girimekar</p>
                <p>Kec. Cilengkrang, Kab. Bandung, Jawa Barat</p>
                <p>&copy; 2025 Desa Girimekar. Semua hak dilindungi.</p>
            </div>
            <div class="flex space-x-4 mt-3 lg:mt-0"> <a href="#" class="hover:text-white"><i
                        class="fab fa-facebook text-xl"></i></a> <a href="#" class="hover:text-white"><i
                        class="fab fa-instagram text-xl"></i></a> <a href="#" class="hover:text-white"><i
                        class="fab fa-youtube text-xl"></i></a> </div>
        </div>
    </footer>
    </main>

    <!-- SCRIPT SLIDER -->
    <script>
        function initSlider(id, interval = 4000) {
            const slider = document.getElementById(id);
            const slides = slider.querySelectorAll(".slides > *");
            const prev = slider.querySelector(".prev");
            const next = slider.querySelector(".next");
            const dotsContainer = slider.querySelector(".dots");
            let index = 0;
            let timer;

            // Buat dots
            slides.forEach((_, i) => {
                const dot = document.createElement("button");
                dot.className = "w-3 h-3 rounded-full bg-white/50 hover:bg-white";
                dot.addEventListener("click", () => showSlide(i));
                dotsContainer.appendChild(dot);
            });

            function showSlide(i) {
                slides[index].classList.add("hidden");
                dotsContainer.children[index].classList.remove("bg-white");
                dotsContainer.children[index].classList.add("bg-white/50");

                index = (i + slides.length) % slides.length;

                slides[index].classList.remove("hidden");
                dotsContainer.children[index].classList.remove("bg-white/50");
                dotsContainer.children[index].classList.add("bg-white");
            }

            function nextSlide() {
                showSlide(index + 1);
            }

            function prevSlide() {
                showSlide(index - 1);
            }

            next.addEventListener("click", nextSlide);
            prev.addEventListener("click", prevSlide);

            function startAuto() {
                timer = setInterval(nextSlide, interval);
            }

            function stopAuto() {
                clearInterval(timer);
            }

            slider.addEventListener("mouseenter", stopAuto);
            slider.addEventListener("mouseleave", startAuto);

            showSlide(0);
            startAuto();
        }

        // Inisialisasi dua slider
        initSlider("bannerSlider", 3000);
        // initSlider("newsSlider", 5000);
        initSlider("employeeSlider", 4000);
        initSlider("siteSlider");
    </script>
    <script>
        //faq
        function toggleFaq(button) {
            const answer = button.nextElementSibling;
            const icon = button.querySelector("i");
            answer.classList.toggle("hidden");
            icon.classList.toggle("rotate-180");
        }
    </script>
    <script type="text/javascript" src="https://widget.komdigi.go.id/gpr-widget-kominfo.min.js">
    </script>
    <script>
  let current = 0;
  const slider = document.getElementById('slider');
  const total = slider.children.length;

  function showSlide(index) {
    if (index < 0) index = total - 1;
    if (index >= total) index = 0;
    current = index;
    slider.style.transform = `translateX(-${100 * current}%)`;
  }

  function nextSlide() { showSlide(current + 1); }
  function prevSlide() { showSlide(current - 1); }

  // Auto play
  setInterval(() => { nextSlide(); }, 4000);
</script>
</body>

</html>