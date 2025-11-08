<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo csrf_token(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villarentcheap - Sewa Villa Murah di Bali</title>
    <!-- Memuat Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Memuat Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Memuat ikon (untuk bintang rating, dll) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        /* Menggunakan font Inter sebagai default */
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Animasi untuk perpindahan halaman (fade-in) */
        .page-fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Kelas untuk menyembunyikan halaman */
        .hidden-page {
            display: none;
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- ===== NAVBAR ===== -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo/Nama Perusahaan -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" id="nav-logo" class="text-2xl font-bold text-teal-600">
                        <i class="fas fa-home mr-2"></i>Villarentcheap
                    </a>
                </div>
                <!-- Menu Navigasi -->
                <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                    <a href="#" id="nav-home" class="nav-link border-b-2 border-teal-500 text-gray-900 inline-flex items-center px-1 pt-1 text-sm font-medium">
                        Dashboard
                    </a>
                    <a href="#" id="nav-rent" class="nav-link border-b-2 border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 text-sm font-medium">
                        Sewa Villa
                    </a>
                </div>
                <!-- Tombol Login/Info Pengguna -->
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
                    <div id="user-info" class="hidden flex items-center">
                        <span id="user-email" class="text-sm text-gray-700 mr-4"></span>
                        <button id="logout-button" class="bg-red-500 text-white px-3 py-1 rounded-md text-sm font-medium hover:bg-red-600 transition-colors">
                            Logout
                        </button>
                    </div>
                    <div id="login-nav-button">
                        <a href="#" id="nav-login" class="nav-link bg-teal-500 text-white px-3 py-1 rounded-md text-sm font-medium hover:bg-teal-600 transition-colors">
                            Login
                        </a>
                    </div>
                </div>
                <!-- Tombol Menu Mobile -->
                <div class="-mr-2 flex items-center sm:hidden">
                    <button type="button" id="mobile-menu-button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-teal-500" aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Buka menu</span>
                        <i id="mobile-menu-icon" class="fas fa-bars fa-lg"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu Mobile (muncul saat di-klik) -->
        <div class="sm:hidden hidden" id="mobile-menu">
            <div class="pt-2 pb-3 space-y-1">
                <a href="#" id="mobile-nav-home" class="nav-link-mobile bg-teal-50 border-l-4 border-teal-500 text-teal-700 block pl-3 pr-4 py-2 text-base font-medium">Dashboard</a>
                <a href="#" id="mobile-nav-rent" class="nav-link-mobile border-l-4 border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 block pl-3 pr-4 py-2 text-base font-medium">Sewa Villa</a>
                <a href="#" id="mobile-nav-login" class="nav-link-mobile border-l-4 border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 block pl-3 pr-4 py-2 text-base font-medium">Login</a>
            </div>
            <div id="mobile-user-info" class="pt-4 pb-3 border-t border-gray-200 hidden">
                <div class="flex items-center px-4">
                    <div class="ml-3">
                        <div id="mobile-user-email" class="text-base font-medium text-gray-800"></div>
                    </div>
                </div>
                <div class="mt-3 space-y-1">
                    <button id="mobile-logout-button" class="block w-full text-left px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">
                        Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama (Halaman dinamis) -->
    <main class="container mx-auto p-4 sm:p-6 lg:p-8 min-h-[calc(100vh-144px)]">

        <!-- ===== HALAMAN HOME ===== -->
        <section id="home-page" class="page-content page-fade-in">
            <!-- Konten Home Page Anda (tidak berubah) -->
             <div class="relative bg-white shadow-xl rounded-lg overflow-hidden">
                 <div class="absolute inset-0">
                     <img class="w-full h-full object-cover" src="https://placehold.co/1200x500/0D9488/FFFFFF?text=Selamat+Datang+di+Villarentcheap" alt="Hero Image Villa" onerror="this.src='https://placehold.co/1200x500/0D9488/FFFFFF?text=Selamat+Datang+di+Villarentcheap'">
                     <div class="absolute inset-0 bg-teal-800" style="mix-blend-mode: multiply; opacity: 0.6;"></div>
                 </div>
                 <div class="relative px-4 py-16 sm:px-6 sm:py-24 lg:py-32 lg:px-8 text-center">
                     <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                         <span class="block text-white">Selamat Datang di <span class="text-teal-200">Villarentcheap</span></span>
                     </h1>
                     <p class="mt-6 max-w-lg mx-auto text-xl text-teal-100 sm:max-w-3xl">
                         Temukan villa impian Anda di Bali dengan harga terbaik dan proses yang mudah.
                     </p>
                     <div class="mt-10 max-w-sm mx-auto sm:max-w-none sm:flex sm:justify-center">
                         <button id="home-cta-button" class="w-full sm:w-auto flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md shadow-md text-teal-700 bg-white hover:bg-gray-50 transition-colors">
                             Mulai Mencari Villa
                         </button>
                     </div>
                 </div>
            </div>
            <div class="mt-12 bg-white p-8 rounded-lg shadow-lg">
                <h2 class="text-3xl font-bold text-gray-900 text-center">Cara Mudah Menyewa Villa</h2>
                <p class="text-center text-gray-600 mt-2">Ikuti langkah-langkah sederhana berikut untuk liburan tak terlupakan.</p>
                <div class="grid md:grid-cols-3 gap-8 mt-10 text-center">
                    <div class="flex flex-col items-center">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-16 w-16 rounded-full bg-teal-100 text-teal-600">
                                <i class="fas fa-sign-in-alt fa-2x"></i>
                            </div>
                        </div>
                        <h3 class="mt-4 text-xl font-semibold text-gray-900">1. Login atau Daftar</h3>
                        <p class="mt-2 text-gray-600">Buat akun atau masuk untuk mengakses semua fitur dan kemudahan booking.</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-16 w-16 rounded-full bg-teal-100 text-teal-600">
                                <i class="fas fa-search-location fa-2x"></i>
                            </div>
                        </div>
                        <h3 class="mt-4 text-xl font-semibold text-gray-900">2. Cari Villa Impian</h3>
                        <p class="mt-2 text-gray-600">Pilih wilayah di Bali, lihat detail villa, dan temukan yang paling cocok untuk Anda.</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-16 w-16 rounded-full bg-teal-100 text-teal-600">
                                <i class="fas fa-calendar-check fa-2x"></i>
                            </div>
                        </div>
                        <h3 class="mt-4 text-xl font-semibold text-gray-900">3. Booking & Pembayaran</h3>
                        <p class="mt-2 text-gray-600">Pilih tanggal, lakukan pembayaran aman, dan villa impian siap menyambut Anda.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== HALAMAN SEWA (PILIH WILAYAH) ===== -->
        <section id="rent-page" class="page-content hidden-page">
            <!-- Konten Rent Page Anda (tidak berubah) -->
             <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">Pilih Wilayah Villa di Bali</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Canggu -->
                <div class="region-card group relative rounded-lg shadow-lg overflow-hidden cursor-pointer transform hover:scale-105 transition-transform duration-300" data-region="canggu">
                    <img src="https://placehold.co/600x400/14B8A6/FFFFFF?text=Canggu" alt="Canggu" class="w-full h-48 object-cover" onerror="this.src='https://placehold.co/600x400/14B8A6/FFFFFF?text=Canggu'">
                    <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-20 transition-all duration-300"></div>
                    <div class="absolute bottom-0 left-0 p-4">
                        <h3 class="text-2xl font-bold text-white">Canggu</h3>
                        <a href="https://www.google.com/maps/place/Canggu" target="_blank" class="text-sm text-teal-200 hover:text-white transition-all duration-300 opacity-0 group-hover:opacity-100 flex items-center">
                            Lihat Peta <i class="fas fa-map-marker-alt ml-1.5"></i>
                        </a>
                    </div>
                </div>
                <!-- Pecatu -->
                <div class="region-card group relative rounded-lg shadow-lg overflow-hidden cursor-pointer transform hover:scale-105 transition-transform duration-300" data-region="pecatu">
                    <img src="https://placehold.co/600x400/0D9488/FFFFFF?text=Pecatu" alt="Pecatu" class="w-full h-48 object-cover" onerror="this.src='https://placehold.co/600x400/0D9488/FFFFFF?text=Pecatu'">
                    <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-20 transition-all duration-300"></div>
                    <div class="absolute bottom-0 left-0 p-4">
                        <h3 class="text-2xl font-bold text-white">Pecatu</h3>
                        <a href="https://www.google.com/maps/place/Pecatu" target="_blank" class="text-sm text-teal-200 hover:text-white transition-all duration-300 opacity-0 group-hover:opacity-100 flex items-center">
                            Lihat Peta <i class="fas fa-map-marker-alt ml-1.5"></i>
                        </a>
                    </div>
                </div>
                <!-- Jimbaran -->
                <div class="region-card group relative rounded-lg shadow-lg overflow-hidden cursor-pointer transform hover:scale-105 transition-transform duration-300" data-region="jimbaran">
                    <img src="https://placehold.co/600x400/0F766E/FFFFFF?text=Jimbaran" alt="Jimbaran" class="w-full h-48 object-cover" onerror="this.src='https://placehold.co/600x400/0F766E/FFFFFF?text=Jimbaran'">
                    <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-20 transition-all duration-300"></div>
                    <div class="absolute bottom-0 left-0 p-4">
                        <h3 class="text-2xl font-bold text-white">Jimbaran</h3>
                        <a href="https://www.google.com/maps/place/Jimbaran" target="_blank" class="text-sm text-teal-200 hover:text-white transition-all duration-300 opacity-0 group-hover:opacity-100 flex items-center">
                            Lihat Peta <i class="fas fa-map-marker-alt ml-1.5"></i>
                        </a>
                    </div>
                </div>
                <!-- Tabanan -->
                <div class="region-card group relative rounded-lg shadow-lg overflow-hidden cursor-pointer transform hover:scale-105 transition-transform duration-300" data-region="tabanan">
                    <img src="https://placehold.co/600x400/134E4A/FFFFFF?text=Tabanan" alt="Tabanan" class="w-full h-48 object-cover" onerror="this.src='https://placehold.co/600x400/134E4A/FFFFFF?text=Tabanan'">
                    <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-20 transition-all duration-300"></div>
                    <div class="absolute bottom-0 left-0 p-4">
                        <h3 class="text-2xl font-bold text-white">Tabanan</h3>
                        <a href="https://www.google.com/maps/place/Tabanan" target="_blank" class="text-sm text-teal-200 hover:text-white transition-all duration-300 opacity-0 group-hover:opacity-100 flex items-center">
                            Lihat Peta <i class="fas fa-map-marker-alt ml-1.5"></i>
                        </a>
                    </div>
                </div>
                <!-- Bedugul -->
                <div class="region-card group relative rounded-lg shadow-lg overflow-hidden cursor-pointer transform hover:scale-105 transition-transform duration-300" data-region="bedugul">
                    <img src="https://placehold.co/600x400/115E59/FFFFFF?text=Bedugul" alt="Bedugul" class="w-full h-48 object-cover" onerror="this.src='https.placehold.co/600x400/115E59/FFFFFF?text=Bedugul'">
                    <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-20 transition-all duration-300"></div>
                    <div class="absolute bottom-0 left-0 p-4">
                        <h3 class="text-2xl font-bold text-white">Bedugul</h3>
                        <a href="https://www.google.com/maps/place/Bedugul" target="_blank" class="text-sm text-teal-200 hover:text-white transition-all duration-300 opacity-0 group-hover:opacity-100 flex items-center">
                            Lihat Peta <i class="fas fa-map-marker-alt ml-1.5"></i>
                        </a>
                    </div>
                </div>
                <!-- Kintamani -->
                <div class="region-card group relative rounded-lg shadow-lg overflow-hidden cursor-pointer transform hover:scale-105 transition-transform duration-300" data-region="kintamani">
                    <img src="https://placehold.co/600x400/042F2E/FFFFFF?text=Kintamani" alt="Kintamani" class="w-full h-48 object-cover" onerror="this.src='https.placehold.co/600x400/042F2E/FFFFFF?text=Kintamani'">
                    <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-20 transition-all duration-300"></div>
                    <div class="absolute bottom-0 left-0 p-4">
                        <h3 class="text-2xl font-bold text-white">Kintamani</h3>
                        <a href="https://www.google.com/maps/place/Kintamani" target="_blank" class="text-sm text-teal-200 hover:text-white transition-all duration-300 opacity-0 group-hover:opacity-100 flex items-center">
                            Lihat Peta <i class="fas fa-map-marker-alt ml-1.5"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== HALAMAN DAFTAR VILLA (E-COMMERCE) ===== -->
        <section id="list-page" class="page-content hidden-page">
            <!-- Konten List Page Anda (tidak berubah) -->
             <div class="flex items-center mb-6">
                 <button id="back-to-regions" class="text-teal-600 hover:text-teal-800">
                     <i class="fas fa-arrow-left mr-2"></i>Kembali ke Wilayah
                 </button>
             </div>
            <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center" id="list-page-title">Daftar Villa di Canggu</h2>
            
            <!-- Kontainer untuk daftar villa -->
            <div id="villa-list-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <!-- Template Villa Card (akan di-clone oleh JS) -->
            </div>
        </section>

        <!-- ===== HALAMAN DETAIL VILLA ===== -->
        <section id="details-page" class="page-content hidden-page">
            <!-- Konten Detail Page Anda (tidak berubah) -->
            <div class="flex items-center mb-6">
                <button id="back-to-list" class="text-teal-600 hover:text-teal-800">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Villa
                </button>
            </div>
            <div class="bg-white rounded-lg shadow-xl overflow-hidden">
                <!-- Galeri Gambar -->
                <div class="grid grid-cols-1 md:grid-cols-2">
                    <img id="detail-img-1" src="https://placehold.co/800x600/0D9488/FFFFFF?text=Villa+Utama" alt="Foto Villa 1" class="w-full h-96 object-cover" onerror="this.src='https://placehold.co/800x600/0D9488/FFFFFF?text=Villa+Utama'">
                    <div class="grid grid-cols-2 gap-0.5">
                        <img id="detail-img-2" src="https://placehold.co/400x300/14B8A6/FFFFFF?text=Kamar" alt="Foto Villa 2" class="w-full h-48 object-cover" onerror="this.src='https://placehold.co/400x300/14B8A6/FFFFFF?text=Kamar'">
                        <img id="detail-img-3" src="https://placehold.co/400x300/14B8A6/FFFFFF?text=Kolam" alt="Foto Villa 3" class="w-full h-48 object-cover" onerror="this.src='https://placehold.co/400x300/14B8A6/FFFFFF?text=Kolam'">
                        <img id="detail-img-4" src="https://placehold.co/400x300/0F766E/FFFFFF?text=Taman" alt="Foto Villa 4" class="w-full h-48 object-cover" onerror="this.src='https://placehold.co/400x300/0F766E/FFFFFF?text=Taman'">
                        <!-- PERUBAHAN HTML 3: Memperbaiki typo 'Tsrc' menjadi 'src' -->
                        <img id="detail-img-5" src="https://placehold.co/400x300/0F766E/FFFFFF?text=Ruang+Tamu" alt="Foto Villa 5" class="w-full h-48 object-cover" onerror="this.src='https://placehold.co/400x300/0F766E/FFFFFF?text=Ruang+Tamu'">
                    </div>
                </div>
                <div class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Kolom Kiri (Info Utama) -->
                    <div class="md:col-span-2">
                        <h2 id="detail-name" class="text-3xl font-bold text-gray-900">Nama Villa Mewah</h2>
                        <div class="flex items-center mt-2">
                            <span class="text-yellow-500"><i class="fas fa-star"></i></span>
                            <span id="detail-rating" class="ml-1 text-gray-600 text-sm">4.9 (120 Ulasan)</span>
                        </div>
                        <p id="detail-location" class="text-gray-600 mt-3"><i class="fas fa-map-marker-alt text-teal-600 mr-1.5"></i>Jl. Raya Canggu No. 88, Kuta Utara, Badung, Bali</p>
                        
                        <hr class="my-6">
                        <h3 class="text-xl font-semibold text-gray-900">Tentang Villa Ini</h3>
                        <p id="detail-description" class="mt-3 text-gray-600">
                            Nikmati kemewahan dan ketenangan di villa pribadi kami. Dengan desain modern tropis, kolam renang pribadi, dan pemandangan sawah yang menakjubkan.
                        </p>
                        <h3 class="text-xl font-semibold text-gray-900 mt-6">Fasilitas</h3>
                        <div id="detail-amenities" class="grid grid-cols-2 gap-4 mt-3 text-gray-700">
                            <!-- Fasilitas dimuat oleh JS -->
                        </div>
                        <hr class="my-6">
                        <h3 class="text-xl font-semibold text-gray-900">Ulasan (120)</h3>
                        <div class="mt-4 space-y-4">
                            <!-- Contoh Ulasan 1 -->
                            <div class="border-b pb-4">
                                <div class="flex items-center">
                                    <span class="font-semibold">Budi Santoso</span>
                                    <span class="ml-4 text-yellow-500"><i class="fas fa-star"></i> 5.0</span>
                                </div>
                                <p class="text-gray-600 mt-1">Villanya luar biasa! Bersih, mewah, dan pelayanannya sangat ramah. Kolam renangnya juara. Pasti kembali lagi!</p>
                            </div>
                            <!-- Contoh Ulasan 2 -->
                            <div class="border-b pb-4">
                                <div class="flex items-center">
                                    <span class="font-semibold">Anita Jaya</span>
                                    <span class="ml-4 text-yellow-500"><i class="fas fa-star"></i> 4.8</span>
                                </div>
                                <p class="text-gray-600 mt-1">Tempat yang sangat nyaman untuk liburan keluarga. Lokasi strategis dekat dengan kafe-kafe hits di Canggu.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Kolom Kanan (Booking Card) -->
                    <div class="md:col-span-1">
                        <div class="sticky top-24 bg-gray-50 rounded-lg shadow-lg p-6 border border-gray-200">
                            <p class="text-2xl font-bold text-teal-600">
                                <span id="detail-price">Rp 2.500.000</span>
                                <span class="text-sm font-normal text-gray-500"> / malam</span>
                            </p>
                            <p class="text-sm text-gray-500 mt-1">Harga sudah termasuk pajak dan layanan.</p>
                            <button id="book-now-button" class="mt-6 w-full bg-teal-500 text-white font-bold py-3 px-4 rounded-lg hover:bg-teal-600 transition-colors duration-300 transform hover:scale-105">
                                Booking Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== HALAMAN LOGIN / REGISTER ===== -->
        <section id="login-page" class="page-content hidden-page">
            <!-- Konten Login/Register Page Anda (tidak berubah) -->
            <div class="min-h-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
                <div class="max-w-md w-full space-y-8">
                    <!-- Kontainer Form -->
                    <div class="bg-white p-8 rounded-2xl shadow-xl">
                        
                        <!-- Form Login (Default) -->
                        <div id="login-form-container">
                            <h2 class="text-center text-3xl font-extrabold text-gray-900">
                                Login ke Akun Anda
                            </h2>
                            <p class="mt-2 text-center text-sm text-gray-600">
                                Atau
                                <button id="show-register-form" class="font-medium text-teal-600 hover:text-teal-500">
                                    daftar akun baru
                                </button>
                            </p>
                            <form id="login-form" class="mt-8 space-y-6" action="#" method="POST">
                                <input type="hidden" name="remember" value="true">
                                <div class="rounded-md shadow-sm -space-y-px">
                                    <div>
                                        <label for="login-email" class="sr-only">Email address</label>
                                        <input id="login-email" name="email" type="email" autocomplete="email" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-teal-500 focus:border-teal-500 focus:z-10 sm:text-sm" placeholder="Alamat email">
                                    </div>
                                    <div>
                                        <label for="login-password" class="sr-only">Password</label>
                                        <input id="login-password" name="password" type="password" autocomplete="current-password" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-teal-500 focus:border-teal-500 focus:z-10 sm:text-sm" placeholder="Password">
                                    </div>
                                </div>
                                <div id="login-error" class="text-red-500 text-sm hidden"></div>
                                <div>
                                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                                        Login
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Form Register (Hidden) -->
                        <div id="register-form-container" class="hidden">
                            <h2 class="text-center text-3xl font-extrabold text-gray-900">
                                Buat Akun Baru
                            </h2>
                            <p class="mt-2 text-center text-sm text-gray-600">
                                Atau
                                <button id="show-login-form" class="font-medium text-teal-600 hover:text-teal-500">
                                    login ke akun yang sudah ada
                                </button>
                            </p>
                            <form id="register-form" class="mt-8 space-y-6" action="#" method="POST">
                                <div class="rounded-md shadow-sm -space-y-px">
                                    <div>
                                        <label for="register-name" class="sr-only">Nama Lengkap</label>
                                        <input id="register-name" name="name" type="text" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-teal-500 focus:border-teal-500 focus:z-10 sm:text-sm" placeholder="Nama Lengkap">
                                    </div>
                                    <div>
                                        <label for="register-email" class="sr-only">Email address</label>
                                        <input id="register-email" name="email" type="email" autocomplete="email" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-teal-500 focus:border-teal-500 focus:z-10 sm:text-sm" placeholder="Alamat email">
                                    </div>
                                    <div>
                                        <label for="register-password" class="sr-only">Password</label>
                                        <!-- PERUBAHAN HTML 1: Menghapus 'rounded-b-md' dari input password -->
                                        <input id="register-password" name="password" type="password" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-teal-500 focus:border-teal-500 focus:z-10 sm:text-sm" placeholder="Password (minimal 6 karakter)">
                                    </div>
                                    <!-- PERUBAHAN HTML 2: Menambahkan input 'password_confirmation' -->
                                    <div>
                                        <label for="register-password-confirmation" class="sr-only">Konfirmasi Password</label>
                                        <input id="register-password-confirmation" name="password_confirmation" type="password" required class="appearance-none rounded-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-teal-500 focus:border-teal-500 focus:z-10 sm:text-sm" placeholder="Konfirmasi Password">
                                    </div>
                                </div>
                                <div id="register-error" class="text-red-500 text-sm hidden"></div>
                                <div>
                                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                                        Daftar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== HALAMAN BOOKING / RESERVASI ===== -->
        <section id="booking-page" class="page-content hidden-page">
            <!-- Konten Booking Page Anda (tidak berubah) -->
            <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">Formulir Reservasi</h2>
            <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Kolom Kiri: Form Reservasi -->
                <div class="md:col-span-2 bg-white p-8 rounded-lg shadow-lg">
                    <h3 class="text-xl font-semibold mb-4">Detail Pemesanan</h3>
                    <form id="reservation-form" class="space-y-4">
                        <div>
                            <label for="booking-checkin" class="block text-sm font-medium text-gray-700">Tanggal Check-in</label>
                            <input type="date" id="booking-checkin" name="checkin" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm p-2.5">
                        </div>
                        <div>
                            <label for="booking-checkout" class="block text-sm font-medium text-gray-700">Tanggal Check-out</label>
                            <input type="date" id="booking-checkout" name="checkout" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm p-2.5">
                        </div>
                        <div>
                            <label for="booking-guests" class="block text-sm font-medium text-gray-700">Jumlah Tamu</label>
                            <input type="number" id="booking-guests" name="guests" min="1" max="10" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 sm:text-sm p-2.5" placeholder="Contoh: 2">
                        </div>
                        
                        <h3 class="text-xl font-semibold pt-6 mb-4">Metode Pembayaran</h3>
                        <div class="space-y-3">
                            <div class="flex items-center p-4 border rounded-lg">
                                <input id="payment-cc" name="payment-method" type="radio" value="credit_card" checked class="focus:ring-teal-500 h-4 w-4 text-teal-600 border-gray-300">
                                <label for="payment-cc" class="ml-3 block text-sm font-medium text-gray-700">
                                    Kartu Kredit (Simulasi)
                                </label>
                            </div>
                            <div class="flex items-center p-4 border rounded-lg">
                                <input id="payment-va" name="payment-method" type="radio" value="virtual_account" class="focus:ring-teal-500 h-4 w-4 text-teal-600 border-gray-300">
                                <label for="payment-va" class="ml-3 block text-sm font-medium text-gray-700">
                                    Virtual Account (Simulasi)
                                </label>
                            </div>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full bg-teal-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-teal-700 transition-colors duration-300">
                                Konfirmasi dan Bayar
                            </button>
                        </div>
                        <div id="booking-success" class="mt-4 text-green-600 text-center font-semibold hidden"></div>
                        <div id="booking-error" class="mt-4 text-red-500 text-center hidden"></div>
                    </form>
                </div>
                <!-- Kolom Kanan: Ringkasan Villa -->
                <div class="md:col-span-1">
                    <div class="bg-white rounded-lg shadow-lg p-6 sticky top-24">
                        <h3 class="text-lg font-semibold border-b pb-3">Ringkasan Villa</h3>
                        <img id="booking-villa-img" src="https://placehold.co/600x400" alt="Foto Villa" class="w-full h-40 object-cover rounded-md mt-4" onerror="this.src='https://placehold.co/600x400'">
                        <h4 id="booking-villa-name" class="text-xl font-semibold text-gray-900 mt-3"></h4>
                        <p id="booking-villa-location" class="text-gray-600 text-sm mt-1"></p>
                        <div class="flex items-center mt-2">
                            <span class="text-yellow-500"><i class="fas fa-star"></i></span>
                            <span id="booking-villa-rating" class="ml-1 text-gray-600 text-sm"></span>
                        </div>
                        <hr class="my-4">
                        <div class="flex justify-between text-gray-700">
                            <span>Harga per malam</span>
                            <span id="booking-villa-price" class="font-semibold"></span>
                        </div>
                        <div class="flex justify-between text-gray-700 mt-2">
                            <span>Jumlah malam</span>
                            <span id="booking-nights" class="font-semibold">-</span>
                        </div>
                        <hr class="my-4">
                        <div class="flex justify-between text-gray-900 font-bold text-lg">
                            <span>Total Pembayaran</span>
                            <span id="booking-total-price"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-gray-800 text-gray-300 mt-12">
        <!-- Konten Footer Anda (tidak berubah) -->
         <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
             <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
                 <div>
                     <h3 class="text-xl font-bold text-white mb-2">Villarentcheap</h3>
                     <p class="text-sm">Sewa villa impian Anda di Bali dengan mudah, aman, dan harga terjangkau.</p>
                 </div>
                 <div>
                     <h3 class="text-lg font-semibold text-white mb-2">Hubungi Kami</h3>
                     <p class="text-sm flex items-center justify-center md:justify-start">
                         <i class="fas fa-envelope w-5 mr-2"></i> cs@villarentcheap.com
                     </p>
                     <p class="text-sm flex items-center justify-center md:justify-start mt-1">
                         <i class="fas fa-phone w-5 mr-2"></i> +62 812 3456 7890
                     </p>
                 </div>
                 <div>
                     <h3 class="text-lg font-semibold text-white mb-2">Ikuti Kami</h3>
                     <div class="flex space-x-4 justify-center md:justify-start">
                         <a href="#" class="hover:text-white"><i class="fab fa-facebook-f fa-lg"></i></a>
                         <a href="#" class="hover:text-white"><i class="fab fa-instagram fa-lg"></i></a>
                         <a href="#" class="hover:text-white"><i class="fab fa-twitter fa-lg"></i></a>
                     </div>
                 </div>
             </div>
             <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm">
                 <p>&copy; 2025 Villarentcheap. Seluruh hak cipta dilindungi.</p>
             </div>
         </div>
    </footer>

    <!-- ===== MODAL (Notifikasi Login) ===== -->
    <div id="login-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 hidden transition-opacity duration-300">
        <!-- Konten Modal Anda (tidak berubah) -->
        <div id="login-modal-content" class="bg-white p-8 rounded-lg shadow-2xl max-w-sm w-full text-center transform scale-95 transition-transform duration-300">
            <span class="text-yellow-500 text-5xl mb-4 block"><i class="fas fa-exclamation-triangle"></i></span>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Login Dulu Yuk!</h3>
            <p class="text-gray-600 mb-6">Anda harus login terlebih dahulu untuk dapat melakukan reservasi villa.</p>
            <div class="flex space-x-4">
                <button id="modal-close-button" class="w-full bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg hover:bg-gray-400 transition-colors">
                    Nanti Saja
                </button>
                <button id="modal-login-button" class="w-full bg-teal-500 text-white font-medium py-2 px-4 rounded-lg hover:bg-teal-600 transition-colors">
                    Login Sekarang
                </button>
            </div>
        </div>
    </div>


    <!-- ===== JAVASCRIPT ===== -->
    <script type="module">
    // URL Backend Laravel Anda — use same origin so browser sends session cookie and CSRF token
    // If you run the backend on a different host, change this to that origin (e.g. http://127.0.0.1:8000)
    const LARAVEL_API_URL = window.location.origin; // use same origin by default

        // --- DATA VILLA (MOCK) ---
        // PERUBAHAN JAVASCRIPT 4: Memperbarui struktur data mock
        const mockVillaData = {
            canggu: [
                { 
                    id: "cg001", 
                    region: "canggu", 
                    name: "Ombak Villa by Kozystay - Canggu", 
                    rating: "4.9 (120 Ulasan)", 
                    price: 2500000, 
                    priceFormatted: "Rp 2.500.000", 
                    location: "Jalan Pantai Berawa No.5, 80361 Canggu, Indonesia", 
                    desc: "Ombak Villa by Kozystay - Canggu, akomodasi dengan kolam renang outdoor, terletak di Canggu, 5,9 km dari Pura Petitenget, 11 km dari Terminal Bus Ubung, serta 12 km dari Pura Tanah Lot. Akomodasi ber-AC ini berjarak 9 menit jalan kaki dari Pantai Berawa, dan Anda dapat menikmati WiFi gratis dan parkir pribadi tersedia di tempat.Vila ini memiliki 3 kamar tidur, 4 kamar mandi, seprai, handuk, TV layar datar, ruang makan, dapur lengkap, dan balkon dengan pemandangan kolam.", 
                    amenities: { guests: 6, rooms: 3, baths: 3, pool: true, wifi: true, tv: true }, 
                    // Ganti URL ini dengan URL gambar Anda
                    img_main: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/751871915.jpg?k=b22a50066d94659a9bef529e98496a39d1fa05db1e154f81baa6a6b6bb900abb&o=",
                    img_kamar: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/751871446.jpg?k=ae0d7374c32df01ae62d0d464fa4438f2069673cb89ecae2b00e4e445bf8ddf6&o=",
                    img_kolam: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/751871842.jpg?k=8acdee41f45a0c3b9ec0d94deb872b62e94ab7caf85a1df7828ac6a845b14398&o=",
                    img_taman: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/751871788.jpg?k=8837dd3a7b4ce79648b2db98a4bd02e51d641dcece549449155d03bf5d190641&o=",
                    img_ruangtamu: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/751861410.jpg?k=aa3cdc92c20da61c473f1ce526d202d8d795461aabf172ef47e32716a974dde9&o=https://cf.bstatic.com/xdata/images/hotel/max1024x768/751861410.jpg?k=aa3cdc92c20da61c473f1ce526d202d8d795461aabf172ef47e32716a974dde9&o="
                },
                { 
                    id: "cg002", 
                    region: "canggu", 
                    name: "Echo Beach Paradise", 
                    rating: "4.8 (95 Ulasan)", 
                    price: 1800000, 
                    priceFormatted: "Rp 1.800.000", 
                    location: "Jalan Munduk Kedungu, Gang Dharma, Pererenan, 80351 Canggu, Indonesia", 
                    desc: "Anda mungkin memenuhi syarat diskon Genius di Echo Beach Villa and Apartment. Untuk memeriksa apakah diskon Genius tersedia untuk tanggal yang Anda pilih, login.Diskon Genius di akomodasi ini tergantung tanggal pemesanan, tanggal menginap, dan promo lainnya yang tersedia.Located in a small and private neighbourhood, only 100 metres from Echo Beach, Echo Beach Villa and Apartment offers fully furnished private villas and apartments. Each villa has its own private pool and each apartment building has a big shared swimming pool.All units at Echo Beach Villa and Apartment is air-conditioned. Accommodation will provide you with a spacious dining and living area with a terrace. There is a well-equipped kitchen. Featuring a shower, private bathrooms also come with a hairdryer. You can enjoy a pool view and a garden view from all the rooms.Airport pickup service is available to guests for an additional charge.If you feel like visiting the surroundings, check out Pengembungan Village with quaint Balinese rice paddies about 1 km away or take a stroll down along the shore to surf in Canggu Beach. Ngurah Rai Airport is located 19 km away.Pasangan menyukai lokasinya — mereka memberi nilai 8,9 untuk perjalanan dua orang.", 
                    amenities: { guests: 4, rooms: 2, baths: 2, pool: true, wifi: true, tv: false }, 
                    // Ganti URL ini dengan URL gambar Anda
                    img_main: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/433670628.jpg?k=253d617aacf46f3fa5567c0dad22f5f83b2064755e8ec52cee96f72a596d7b13&o=",
                    img_kamar: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/536420949.jpg?k=95fc104965a345f0777f1ad99f3f5c5bb25e1426d9c0f7d253df0863d195b1ea&o=",
                    img_kolam: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/84091388.jpg?k=33a87345b9eb650528a1e471e047f9c86e93984aadb663a61bfeb165007d5b91&o=",
                    img_taman: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/506064479.jpg?k=9d280a44ee83fcc9d7acb3a1feedb9e0f2f9614f2ec383cdaf9cf0213d8f9eca&o=",
                    img_ruangtamu: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/81079106.jpg?k=13cbef7c2dad434ab4b7eeb4f9562459ce6a761ba7fa04e12749429eaed68639&o="
                }
            ],
            pecatu: [
                { 
                    id: "pc001", 
                    region: "pecatu", 
                    name: "Suluban Cliff Bali Villa", 
                    rating: "5.0 (200 Ulasan)", 
                    price: 7500000, 
                    priceFormatted: "Rp 7.500.000", 
                    location: "9 Jalan Pantai Suluban, 80361 Uluwatu, Indonesia", 
                    desc: "Hanya terletak beberapa langkah dari Pantai Thomas, Suluban Cliff Bali Villa menawarkan akomodasi di Uluwatu dengan akses ke kolam renang outdoor, lounge bersama, serta dapur bersama. Vila ini mempunyai kolam renang pribadi, taman, dan parkir pribadi gratis. Vila ini memiliki 4 kamar tidur, 5 kamar mandi, seprai, handuk, TV layar datar dengan saluran kabel, ruang makan, dapur lengkap, dan teras dengan pemandangan laut. Pura Uluwatu berjarak 2,8 km dari vila, sementara Garuda Wisnu Kencana terletak sejauh 12 km.", 
                    amenities: { guests: 8, rooms: 4, baths: 5, pool: true, wifi: true, tv: true }, 
                    // Ganti URL ini dengan URL gambar Anda
                    img_main: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/759835994.jpg?k=ca24317f6e2e780d345614d508ff4403e1611d0c577a45bc6677079ae4d57e3a&o=",
                    img_kamar: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/759835875.jpg?k=1590796fd83d50ae3ed39146a9bfcaa0bdd402cfcab27c13c06137f4d0296621&o=",
                    img_kolam: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/759835857.jpg?k=176920f93091e900e54fdb2de68feeea32f78ad0ff0401cc74b479af0f194a02&o=",
                    img_taman: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/759835961.jpg?k=3641503dbcc1129f956118df8294e88fd208627a523cc4c9d17a4618ff8fa627&o=",
                    img_ruangtamu: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/759835792.jpg?k=cb7cad88b77f63faf2b524ab2d73d9e553231207ccb150704d84abd15b385a7e&o="
                }
            ],
            jimbaran: [
                { 
                    id: "jb001", 
                    region: "jimbaran", 
                    name: "Jimbaran Bay Beach Resort and Spa by Prabhu", 
                    rating: "4.7 (150 Ulasan)", 
                    price: 2100000, 
                    priceFormatted: "Rp 2.100.000", 
                    location: "Jl. Pantai Kedonganan, Tuban, 80361 Jimbaran, Indonesia", 
                    desc: "Anda mungkin memenuhi syarat diskon Genius di Jimbaran Bay Beach Resort and Spa by Prabhu. Untuk memeriksa apakah diskon Genius tersedia untuk tanggal yang Anda pilih, login.Diskon Genius di akomodasi ini tergantung tanggal pemesanan, tanggal menginap, dan promo lainnya yang tersedia.Jimbaran Bay Beach Resort & Spa menawarkan akomodasi dengan kolam renang luar ruangan dan bar kolam renang. Anda dapat menikmati koktail di bar atap yang menghadap ke laut. Wi-Fi dapat diakses gratis di seluruh area akomodasi, dan tempat parkir tersedia gratis. Kawasan restoran seafood di Jimbaran dapat dijangkau dengan berjalan kaki.Kamar-kamar luas di resor ini memiliki AC. Beberapa unit menawarkan balkon dengan pemandangan pegunungan, kolam renang, atau kota. Berbagai kenyamanan dan fasilitas modern yang tersedia meliputi TV kabel layar datar dan fasilitas membuat teh/kopi. Semua kamar mandi pribadi menyediakan shower dan perlengkapan mandi gratis. Fasilitas tambahan seperti sandal dan handuk bersih juga disediakan.Anda dapat mencicipi hidangan Bali dan internasional di HIU Restaurant & Wine Lounge. Setelah seharian beraktivitas, Anda dapat menikmati minuman spesial di BARUNA Sky Lounge. Selain itu, Anda juga dapat memesan layanan kamar.Resor ini menawarkan resepsionis 24 jam yang dapat melayani kebutuhan Anda. Rental sepeda dan mobil serta antar-jemput bandara dapat diatur dengan biaya tambahan.Jimbaran Bay Beach Resort and Spa terletak 3,9 km dari The Rock Bar. Bandara Internasional Ngurah Rai berjarak 3 km.Pasangan menyukai lokasinya — mereka memberi nilai 8,2 untuk perjalanan dua orang.", 
                    amenities: { guests: 6, rooms: 3, baths: 2, pool: true, wifi: true, tv: true }, 
                    img_main: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/727089868.jpg?k=22f95f45c1ffa133231a49ffe4934dc639178500ce393fa70fa7fd82c0daae36&o=",
                    img_kamar: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/591151960.jpg?k=ab2a90f05c694d5fe0ea9bc2a9edbd3a51bb92995c502e9475e3e7405747957a&o=",
                    img_kolam: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/688804851.jpg?k=ffb202b61762d476a9ef00e399f086064326dc2eb4a5694e46d12a360a22f8c3&o=",
                    img_taman: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/79818563.jpg?k=ff34f8161ea5f888fce7bc9cdf1ce19d181e9ad48888cc259f5c11789faed07c&o=",
                    img_ruangtamu: "https://cf.bstatic.com/xdata/images/hotel/max1024x768/670317040.jpg?k=8f59823d3ab298bd02a02d6416f1873b1b201c9df062386c3892aaa67365298d&o="
                }
            ],
            tabanan: [
                { 
                    id: "tb001", 
                    region: "tabanan", 
                    name: "Ricefield View Lodge", 
                    rating: "4.8 (88 Ulasan)", 
                    price: 1500000, 
                    priceFormatted: "Rp 1.500.000", 
                    location: "Selemadeg Timur, Tabanan", 
                    desc: "Rasakan kedamaian sejati Bali di tengah sawah. Villa joglo otentik dengan sentuhan modern dan ketenangan.", 
                    amenities: { guests: 4, rooms: 2, baths: 2, pool: true, wifi: true, tv: false }, 
                    img_main: "https://placehold.co/800x600/134E4A/FFFFFF?text=Ricefield+View+Lodge",
                    img_kamar: "https://placehold.co/400x300/14B8A6/FFFFFF?text=Kamar",
                    img_kolam: "https://placehold.co/400x300/14B8A6/FFFFFF?text=Kolam",
                    img_taman: "https://placehold.co/400x300/0F766E/FFFFFF?text=Taman",
                    img_ruangtamu: "https://placehold.co/400x300/0F766E/FFFFFF?text=Ruang+Tamu"
                }
            ],
            bedugul: [
                { 
                    id: "bd001", 
                    region: "bedugul", 
                    name: "Danau Beratan Cabin", 
                    rating: "4.6 (70 Ulasan)", 
                    price: 1200000, 
                    priceFormatted: "Rp 1.200.000", 
                    location: "Candikuning, Bedugul", 
                    desc: "Cabin kayu yang sejuk dan nyaman dengan pemandangan Danau Beratan. Sempurna untuk melarikan diri dari panas.", 
                    amenities: { guests: 4, rooms: 2, baths: 1, pool: false, wifi: true, tv: true }, 
                    img_main: "https://placehold.co/800x600/115E59/FFFFFF?text=Danau+Beratan+Cabin",
                    img_kamar: "https://placehold.co/400x300/14B8A6/FFFFFF?text=Kamar",
                    img_kolam: "https://placehold.co/400x300/14B8A6/FFFFFF?text=Kolam",
                    img_taman: "https://placehold.co/400x300/0F766E/FFFFFF?text=Taman",
                    img_ruangtamu: "https://placehold.co/400x300/0F766E/FFFFFF?text=Ruang+Tamu"
                }
            ],
            kintamani: [
                { 
                    id: "kt001", 
                    region: "kintamani", 
                    name: "Mount Batur Viewpoint", 
                    rating: "4.7 (110 Ulasan)", 
                    price: 1600000, 
                    priceFormatted: "Rp 1.600.000", 
                    location: "Penelokan, Kintamani", 
                    desc: "Bangun tidur dengan pemandangan menakjubkan Gunung dan Danau Batur dari kamar Anda. Udara sejuk dan pengalaman tak terlupakan.", 
                    amenities: { guests: 2, rooms: 1, baths: 1, pool: false, wifi: true, tv: false }, 
                    img_main: "https://placehold.co/800x600/042F2E/FFFFFF?text=Mount+Batur+Viewpoint",
                    img_kamar: "https://placehold.co/400x300/14B8A6/FFFFFF?text=Kamar",
                    img_kolam: "https://placehold.co/400x300/14B8A6/FFFFFF?text=Kolam",
                    img_taman: "https://placehold.co/400x300/0F766E/FFFFFF?text=Taman",
                    img_ruangtamu: "https://placehold.co/400x300/0F766E/FFFFFF?text=Ruang+Tamu"
                }
            ]
        };

        // --- VARIABEL GLOBAL ---
        const allPages = document.querySelectorAll('.page-content');
        const allNavLinks = document.querySelectorAll('.nav-link');
        const allMobileNavLinks = document.querySelectorAll('.nav-link-mobile');
        let currentRegion = '';
        let currentVilla = null; // Menyimpan data villa yang sedang dilihat
        
        // --- State Autentikasi Baru ---
        let currentUser = null;
        let authToken = null;

        // --- FUNGSI NAVIGASI & TAMPILAN ---
        // ... (Semua fungsi navigasi seperti showPage, updateNavActiveState, dll. tetap sama) ...
        
        // Fungsi utama untuk pindah halaman
        function showPage(pageId) {
            allPages.forEach(page => {
                page.classList.add('hidden-page');
                page.classList.remove('page-fade-in');
            });

            const targetPage = document.getElementById(pageId);
            if (targetPage) {
                targetPage.classList.remove('hidden-page');
                setTimeout(() => targetPage.classList.add('page-fade-in'), 10);
            }

            updateNavActiveState(pageId);
            document.getElementById('mobile-menu').classList.add('hidden');
            document.getElementById('mobile-menu-icon').classList.remove('fa-times');
            document.getElementById('mobile-menu-icon').classList.add('fa-bars');
        }

        // Fungsi untuk update style navbar
        function updateNavActiveState(activePageId) {
            const pageMap = {
                'home-page': ['nav-home', 'mobile-nav-home'],
                'rent-page': ['nav-rent', 'mobile-nav-rent'],
                'list-page': ['nav-rent', 'mobile-nav-rent'],
                'details-page': ['nav-rent', 'mobile-nav-rent'],
                'login-page': ['nav-login', 'mobile-nav-login'],
                'booking-page': ['nav-rent', 'mobile-nav-rent'],
            };

            const activeLinks = pageMap[activePageId] || [];

            // Reset semua nav link (Desktop)
            allNavLinks.forEach(link => {
                link.classList.remove('border-teal-500', 'text-gray-900');
                link.classList.add('border-transparent', 'text-gray-500', 'hover:border-gray-300', 'hover:text-gray-700');
            });
            document.getElementById('nav-login').classList.remove('border-b-2', 'border-teal-500', 'text-gray-900');
            
            // Terapkan style aktif (Desktop)
            activeLinks.forEach(linkId => {
                const activeLink = document.getElementById(linkId);
                if (activeLink && linkId !== 'nav-login') {
                    activeLink.classList.add('border-teal-500', 'text-gray-900');
                    activeLink.classList.remove('border-transparent', 'text-gray-500', 'hover:border-gray-300', 'hover:text-gray-700');
                }
            });

            // Reset semua nav link (Mobile)
            allMobileNavLinks.forEach(link => {
                link.classList.remove('bg-teal-50', 'border-teal-500', 'text-teal-700');
                link.classList.add('border-transparent', 'text-gray-600', 'hover:bg-gray-50', 'hover:border-gray-300', 'hover:text-gray-800');
            });

            // Terapkan style aktif (Mobile)
            activeLinks.forEach(linkId => {
                const activeMobileLink = document.getElementById(linkId.replace('nav-', 'mobile-nav-'));
                if (activeMobileLink) {
                    activeMobileLink.classList.add('bg-teal-50', 'border-teal-500', 'text-teal-700');
                    activeMobileLink.classList.remove('border-transparent', 'text-gray-600', 'hover:bg-gray-50', 'hover:border-gray-300', 'hover:text-gray-800');
                }
            });
        }

        // Tampilkan daftar villa berdasarkan wilayah
        function showVillaListPage(region) {
            currentRegion = region;
            const villas = mockVillaData[region] || [];
            const container = document.getElementById('villa-list-container');
            const title = document.getElementById('list-page-title');
            
            const regionName = region.charAt(0).toUpperCase() + region.slice(1);
            title.textContent = `Daftar Villa di ${regionName}`;
            
            container.innerHTML = '';
            
            if (villas.length === 0) {
                container.innerHTML = `<p class="text-gray-600 col-span-full text-center">Belum ada villa yang terdaftar di wilayah ${regionName}.</p>`;
                showPage('list-page');
                return;
            }

            villas.forEach(villa => {
                const card = document.createElement('div');
                card.className = "villa-card bg-white rounded-lg shadow-lg overflow-hidden transform hover:shadow-xl transition-shadow duration-300 cursor-pointer";
                card.setAttribute('data-id', villa.id);
                card.setAttribute('data-region', villa.region);
                
                // PERUBAHAN JAVASCRIPT 5: Menggunakan villa.img_main
                card.innerHTML = `
                    <img src="${villa.img_main}" alt="Foto ${villa.name}" class="w-full h-56 object-cover" onerror="this.src='https://placehold.co/600x400'">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold text-gray-900 truncate">${villa.name}</h3>
                        <div class="flex items-center mt-1">
                            <span class="text-yellow-500"><i class="fas fa-star"></i></span>
                            <span class="ml-1 text-gray-600 text-sm">${villa.rating}</span>
                        </div>
                        <p class="text-lg font-bold text-teal-600 mt-3">${villa.priceFormatted} <span class="text-sm font-normal text-gray-500">/ malam</span></p>
                    </div>
                `;
                card.addEventListener('click', () => {
                    showVillaDetailsPage(villa.id, villa.region);
                });
                container.appendChild(card);
            });

            showPage('list-page');
        }

        // Tampilkan halaman detail villa
        function showVillaDetailsPage(villaId, region) {
            const villa = mockVillaData[region]?.find(v => v.id === villaId);
            if (!villa) return;
            
            currentVilla = villa; 

            document.getElementById('detail-name').textContent = villa.name;
            document.getElementById('detail-rating').textContent = villa.rating;
            document.getElementById('detail-location').innerHTML = `<i class="fas fa-map-marker-alt text-teal-600 mr-1.5"></i>${villa.location}`;
            document.getElementById('detail-description').textContent = villa.desc;
            document.getElementById('detail-price').textContent = villa.priceFormatted;

            // PERUBAHAN JAVASCRIPT 6: Menggunakan 5 URL gambar yang berbeda
            document.getElementById('detail-img-1').src = villa.img_main;
            document.getElementById('detail-img-2').src = villa.img_kamar;
            document.getElementById('detail-img-3').src = villa.img_kolam;
            document.getElementById('detail-img-4').src = villa.img_taman;
            document.getElementById('detail-img-5').src = villa.img_ruangtamu; // Typo Tsrc sudah diperbaiki di HTML

            const amenities = villa.amenities;
            const amenitiesContainer = document.getElementById('detail-amenities');
            amenitiesContainer.innerHTML = `
                <span class="flex items-center"><i class="fas fa-users text-teal-600 w-5 mr-2"></i>Maks. ${amenities.guests} orang</span>
                <span class="flex items-center"><i class="fas fa-bed text-teal-600 w-5 mr-2"></i>${amenities.rooms} Kamar Tidur</span>
                <span class="flex items-center"><i class="fas fa-bath text-teal-600 w-5 mr-2"></i>${amenities.baths} Kamar Mandi</span>
                ${amenities.pool ? '<span class="flex items-center"><i class="fas fa-swimming-pool text-teal-600 w-5 mr-2"></i>Kolam Renang Pribadi</span>' : ''}
                ${amenities.wifi ? '<span class="flex items-center"><i class="fas fa-wifi text-teal-600 w-5 mr-2"></i>WiFi Cepat</span>' : ''}
                ${amenities.tv ? '<span class="flex items-center"><i class="fas fa-tv text-teal-600 w-5 mr-2"></i>Smart TV</span>' : ''}
            `;

            showPage('details-page');
            window.scrollTo(0, 0); 
        }

        // Tampilkan halaman booking
        function showBookingPage() {
            if (!currentVilla) return;

            // PERUBAHAN JAVASCRIPT 7: Menggunakan img_main untuk ringkasan booking
            document.getElementById('booking-villa-img').src = currentVilla.img_main.replace('800x600', '600x400'); // Tetap gunakan main
            document.getElementById('booking-villa-name').textContent = currentVilla.name;
            document.getElementById('booking-villa-location').textContent = currentVilla.location;
            document.getElementById('booking-villa-rating').textContent = currentVilla.rating;
            document.getElementById('booking-villa-price').textContent = currentVilla.priceFormatted;
            document.getElementById('booking-total-price').textContent = currentVilla.priceFormatted; 
            
            document.getElementById('reservation-form').reset();
            document.getElementById('booking-nights').textContent = "-";
            document.getElementById('booking-total-price').textContent = "-";
            document.getElementById('booking-success').classList.add('hidden');
            document.getElementById('booking-error').classList.add('hidden');

            const today = new Date().toISOString().split('T')[0];
            document.getElementById('booking-checkin').setAttribute('min', today);
            document.getElementById('booking-checkout').setAttribute('min', today);

            showPage('booking-page');
            window.scrollTo(0, 0);
        }

        // Hitung total harga
        function updateBookingPrice() {
            const checkinDate = new Date(document.getElementById('booking-checkin').value);
            const checkoutDate = new Date(document.getElementById('booking-checkout').value);
            
            if (checkinDate && checkoutDate && checkoutDate > checkinDate && currentVilla) {
                const diffTime = Math.abs(checkoutDate - checkinDate);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
                
                const total = diffDays * currentVilla.price;
                
                document.getElementById('booking-nights').textContent = `${diffDays} malam`;
                document.getElementById('booking-total-price').textContent = `Rp ${total.toLocaleString('id-ID')}`;
            } else {
                document.getElementById('booking-nights').textContent = "-";
                document.getElementById('booking-total-price').textContent = "-";
            }
        }

        // Tampilkan modal login
        function showLoginModal() {
            const modal = document.getElementById('login-modal');
            const content = document.getElementById('login-modal-content');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
        }

        // Tutup modal login
        function hideLoginModal() {
            const modal = document.getElementById('login-modal');
            const content = document.getElementById('login-modal-content');
            modal.classList.add('opacity-0');
            content.classList.add('scale-95');
            content.classList.remove('scale-100');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        // --- FUNGSI AUTENTIKASI BARU (LARAVEL API) ---

        // Fungsi untuk mengupdate UI setelah login/logout
        function updateAuthUI() {
            if (currentUser && authToken) {
                // Tampilan jika login
                document.getElementById('user-info').classList.remove('hidden');
                document.getElementById('user-email').textContent = currentUser.email;
                document.getElementById('login-nav-button').classList.add('hidden');

                document.getElementById('mobile-user-info').classList.remove('hidden');
                document.getElementById('mobile-user-email').textContent = currentUser.email;
                document.getElementById('mobile-nav-login').classList.add('hidden');
            } else {
                // Tampilan jika logout
                document.getElementById('user-info').classList.add('hidden');
                document.getElementById('user-email').textContent = '';
                document.getElementById('login-nav-button').classList.remove('hidden');

                document.getElementById('mobile-user-info').classList.add('hidden');
                document.getElementById('mobile-user-email').textContent = '';
                document.getElementById('mobile-nav-login').classList.remove('hidden');
            }
        }
        
        // Menyimpan data auth ke localStorage
        function saveAuthToStorage() {
            if (currentUser && authToken) {
                localStorage.setItem('villaUser', JSON.stringify(currentUser));
                localStorage.setItem('villaToken', authToken);
            } else {
                localStorage.removeItem('villaUser');
                localStorage.removeItem('villaToken');
            }
        }
        
        // Memuat data auth dari localStorage saat halaman dibuka
        function loadAuthFromStorage() {
            const user = localStorage.getItem('villaUser');
            const token = localStorage.getItem('villaToken');
            if (user && token) {
                currentUser = JSON.parse(user);
                authToken = token;
                updateAuthUI();
            }
        }

        // Proses Login
        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            const errorEl = document.getElementById('login-error');
            errorEl.classList.add('hidden');

            try {
                // Pastikan rute /login sudah ada di api.php Anda
                const response = await fetch(`${LARAVEL_API_URL}/api/login`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Login gagal');
                }

                // Sukses login
                currentUser = data.user;
                authToken = data.access_token;
                saveAuthToStorage(); // Simpan ke localStorage
                updateAuthUI();
                showPage('home-page');

            } catch (error) {
                console.error("Error login:", error);
                errorEl.textContent = error.message || "Email atau password salah.";
                errorEl.classList.remove('hidden');
            }
        });

        // Proses Register
        document.getElementById('register-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('register-name').value;
            const email = document.getElementById('register-email').value;
            const password = document.getElementById('register-password').value;
            // PERUBAHAN JAVASCRIPT 1: Ambil nilai konfirmasi password
            const password_confirmation = document.getElementById('register-password-confirmation').value;
            
            const errorEl = document.getElementById('register-error');
            errorEl.classList.add('hidden');

            // PERUBAHAN JAVASCRIPT 2: Validasi client-side
            if (password !== password_confirmation) {
                errorEl.textContent = "Password dan Konfirmasi Password tidak cocok.";
                errorEl.classList.remove('hidden');
                return;
            }

            if (password.length < 6) {
                errorEl.textContent = "Password minimal harus 6 karakter.";
                errorEl.classList.remove('hidden');
                return;
            }

            try {
                // Pastikan rute /register sudah ada di api.php Anda
                const response = await fetch(`${LARAVEL_API_URL}/api/register`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    credentials: 'same-origin',
                    // PERUBAHAN JAVASCRIPT 3: Kirim 'password_confirmation' ke API
                    body: JSON.stringify({ name, email, password, password_confirmation })
                });

                const data = await response.json();

                if (!response.ok) {
                    if (data.errors) {
                        // Menampilkan error validasi
                        const errorMessages = Object.values(data.errors).flat().join(' ');
                        throw new Error(errorMessages);
                    }
                    throw new Error(data.message || 'Registrasi gagal');
                }

                // Sukses registrasi
                currentUser = data.user;
                authToken = data.access_token;
                saveAuthToStorage(); // Simpan ke localStorage
                updateAuthUI();
                showPage('home-page');

            } catch (error) {
                console.error("Error register:", error);
                errorEl.textContent = error.message || "Terjadi kesalahan.";
                errorEl.classList.remove('hidden');
            }
        });

        // Proses Logout
        async function handleLogout() {
            if (!authToken) return;

            try {
                // Pastikan rute /logout sudah ada di api.php dan dilindungi auth:sanctum
                await fetch(`${LARAVEL_API_URL}/api/logout`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${authToken}`,
                        'Accept': 'application/json',
                    }
                });
            } catch (error) {
                console.error("Error logging out from server:", error);
            } finally {
                // Selalu clear data di frontend
                currentUser = null;
                authToken = null;
                saveAuthToStorage(); // Hapus dari localStorage
                updateAuthUI();
                showPage('home-page');
            }
        }
        
        document.getElementById('logout-button').addEventListener('click', handleLogout);
        document.getElementById('mobile-logout-button').addEventListener('click', handleLogout);

        // --- FUNGSI BOOKING BARU (LARAVEL API) ---

        // Tombol "Booking Sekarang" di halaman detail
        document.getElementById('book-now-button').addEventListener('click', () => {
            if (currentUser && authToken) {
                // Jika sudah login, lanjut ke halaman booking
                showBookingPage();
            } else {
                // Jika belum login, tampilkan modal
                showLoginModal();
            }
        });

        // Tombol di dalam modal
        document.getElementById('modal-close-button').addEventListener('click', hideLoginModal);
        document.getElementById('modal-login-button').addEventListener('click', () => {
            hideLoginModal();
            showPage('login-page');
        });

        // Submit form reservasi
        document.getElementById('reservation-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            if (!currentUser || !authToken || !currentVilla) {
                document.getElementById('booking-error').textContent = "Anda harus login untuk memesan.";
                document.getElementById('booking-error').classList.remove('hidden');
                return;
            }

            const checkin = document.getElementById('booking-checkin').value;
            const checkout = document.getElementById('booking-checkout').value;
            const guests = document.getElementById('booking-guests').value;
            const total = document.getElementById('booking-total-price').textContent;

            if (!checkin || !checkout || !guests || total === "-") {
                document.getElementById('booking-error').textContent = "Harap isi semua data dengan benar.";
                document.getElementById('booking-error').classList.remove('hidden');
                return;
            }
            
            document.getElementById('booking-error').classList.add('hidden');
            document.getElementById('booking-success').classList.add('hidden');

            const bookingData = {
                villa_id: currentVilla.id, // Sesuaikan nama field dengan backend
                villa_name: currentVilla.name,
                checkin_date: checkin,
                checkout_date: checkout,
                total_guests: parseInt(guests),
                total_price: total,
                status: "Pending",
                payment_method: document.querySelector('input[name="payment-method"]:checked').value
            };
            
            try {
                // Ini adalah endpoint yang BELUM kita buat di Laravel
                // Anda perlu menambahkan rute 'POST /api/bookings' dan BookingController
                // Untuk sekarang, kita simulasikan sukses
                console.log("Mengirim data booking ke Laravel:", bookingData);
                
                /*
                // KODE UNTUK MASA DEPAN (setelah Anda membuat API booking)
                // Pastikan rute /bookings sudah ada di api.php dan dilindungi auth:sanctum
                const response = await fetch(`${LARAVEL_API_URL}/bookings`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${authToken}` // WAJIB untuk rute terproteksi
                    },
                    body: JSON.stringify(bookingData)
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message || 'Gagal membuat booking');
                }
                
                const result = await response.json();
                console.log("Booking berhasil:", result);
                */

                // Simulasi sukses
                document.getElementById('booking-success').textContent = "Reservasi Anda berhasil (Simulasi)!";
                document.getElementById('booking-success').classList.remove('hidden');
                document.getElementById('reservation-form').reset();
                
                setTimeout(() => {
                    showPage('home-page');
                }, 4000);

            } catch (error) {
                console.error("Error menyimpan booking:", error);
                document.getElementById('booking-error').textContent = `Terjadi kesalahan: ${error.message}`;
                document.getElementById('booking-error').classList.remove('hidden');
            }
        });


        // --- EVENT LISTENER AWAL ---
        document.addEventListener('DOMContentLoaded', () => {

            // Cek apakah user sudah login dari localStorage
            loadAuthFromStorage();

            // Navigasi Navbar (Desktop)
            document.getElementById('nav-logo').addEventListener('click', (e) => { e.preventDefault(); showPage('home-page'); });
            document.getElementById('nav-home').addEventListener('click', (e) => { e.preventDefault(); showPage('home-page'); });
            document.getElementById('nav-rent').addEventListener('click', (e) => { e.preventDefault(); showPage('rent-page'); });
            document.getElementById('nav-login').addEventListener('click', (e) => { e.preventDefault(); showPage('login-page'); });

            // Navigasi Navbar (Mobile)
            document.getElementById('mobile-menu-button').addEventListener('click', () => {
                const menu = document.getElementById('mobile-menu');
                const icon = document.getElementById('mobile-menu-icon');
                menu.classList.toggle('hidden');
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            });
            document.getElementById('mobile-nav-home').addEventListener('click', (e) => { e.preventDefault(); showPage('home-page'); });
            document.getElementById('mobile-nav-rent').addEventListener('click', (e) => { e.preventDefault(); showPage('rent-page'); });
            document.getElementById('mobile-nav-login').addEventListener('click', (e) => { e.preventDefault(); showPage('login-page'); });

            // Tombol CTA di Dashboard
            document.getElementById('home-cta-button').addEventListener('click', () => showPage('rent-page'));

            // Klik Kartu Wilayah
            document.querySelectorAll('.region-card').forEach(card => {
                card.addEventListener('click', (e) => {
                    if (e.target.closest('a')) {
                        return;
                    }
                    const region = card.dataset.region;
                    showVillaListPage(region);
                });
            });

            // Tombol "Kembali"
            document.getElementById('back-to-regions').addEventListener('click', () => showPage('rent-page'));
            document.getElementById('back-to-list').addEventListener('click', () => showVillaListPage(currentRegion));
            
            // Toggle Form Login/Register
            document.getElementById('show-register-form').addEventListener('click', () => {
                document.getElementById('login-form-container').classList.add('hidden');
                document.getElementById('register-form-container').classList.remove('hidden');
            });
            document.getElementById('show-login-form').addEventListener('click', () => {
                document.getElementById('register-form-container').classList.add('hidden');
                document.getElementById('login-form-container').classList.remove('hidden');
            });

            // Listener update harga di halaman booking
            document.getElementById('booking-checkin').addEventListener('change', updateBookingPrice);
            document.getElementById('booking-checkout').addEventListener('change', updateBookingPrice);

            // Tampilkan halaman home saat pertama kali dimuat
            showPage('home-page');
        });

    </script>
</body>
</html>