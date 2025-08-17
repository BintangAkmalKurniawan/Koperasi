<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Anggota</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap"
        rel="stylesheet" />

    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    },
                },
            },
        };
    </script>
</head>

<body class="font-poppins bg-gray-100 text-gray-800">

    <header>
        <nav
            class="bg-white shadow-md fixed top-0 left-0 right-0 z-50 flex justify-between items-center py-3 px-4 sm:px-[7%]">
            <a href="#" class="text-2xl sm:text-3xl font-bold text-[#2e7d32] flex items-center gap-2.5">
                <img src="../img/logo.png" alt="Logo Koperasi" class="h-10 w-10 rounded-full object-cover" />
                BANTENGPUTIH
            </a>

            <div class="hidden md:flex gap-8">
                <a href="#"
                    class="text-base text-[#2e7d32] transition-colors duration-200 hover:text-[#4caf50]">Beranda</a>
                <a href="#"
                    class="text-base text-[#2e7d32] transition-colors duration-200 hover:text-[#4caf50]">Tabungan</a>
                <a href="#"
                    class="text-base text-[#2e7d32] transition-colors duration-200 hover:text-[#4caf50]">Produk</a>
                <a href="#"
                    class="text-base text-[#2e7d32] transition-colors duration-200 hover:text-[#4caf50]">Simpanan</a>
                <a href="#"
                    class="text-base text-[#2e7d32] transition-colors duration-200 hover:text-[#4caf50]">Transaksi</a>
                <a href="#"
                    class="text-base text-[#2e7d32] transition-colors duration-200 hover:text-[#4caf50]">SHU</a>
                <a href="#"
                    class="text-base text-[#2e7d32] transition-colors duration-200 hover:text-[#4caf50]">Profil</a>
            </div>

            <a href="#" id="hamburger-menu" class="md:hidden text-[#2e7d32]">
                <i data-feather="menu"></i>
            </a>

            <div id="navbarNav"
                class="fixed top-0 -right-full bg-white h-screen w-64 shadow-xl z-50 flex flex-col items-start pt-20 p-6 transition-all duration-300 ease-in-out">
                <a href="#" class="text-lg w-full mb-4">Beranda</a>
                <a href="#" class="text-lg w-full mb-4">Tabungan</a>
                <a href="#" class="text-lg w-full mb-4">Produk</a>
                <a href="#" class="text-lg w-full mb-4">Simpanan</a>
                <a href="#" class="text-lg w-full mb-4">Transaksi</a>
                <a href="#" class="text-lg w-full mb-4">SHU</a>
                <a href="#" class="text-lg w-full mb-4">Profil</a>
            </div>
        </nav>
    </header>

    <main class="pt-16">
        <section class="bg-[#4caf50] text-white text-center py-10 px-4">
            <h1 class="text-4xl font-bold tracking-wider">PRODUK ANGGOTA</h1>
        </section>

        <section class="py-16">
            <div class="max-w-7xl mx-auto px-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                    <div
                        class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
                        <img src="https://placehold.co/600x400/a3e635/ffffff?text=Produk+1" alt="Gambar Produk 1"
                            class="w-full h-52 object-cover">
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-xl font-semibold mb-2">Nama Produk Satu</h3>
                            <p class="text-gray-600 text-sm mb-4 flex-grow">Ini adalah deskripsi singkat untuk produk
                                pertama yang dijual oleh anggota koperasi.</p>
                            <a href="detailproduk.html"
                                class="block text-center bg-[#4caf50] text-white font-bold py-2 rounded-md mt-auto transition-colors duration-300 hover:bg-[#218838]">Detail
                                Produk</a>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
                        <img src="https://placehold.co/600x400/86efac/ffffff?text=Produk+2" alt="Gambar Produk 2"
                            class="w-full h-52 object-cover">
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-xl font-semibold mb-2">Nama Produk Dua</h3>
                            <p class="text-gray-600 text-sm mb-4 flex-grow">Deskripsi singkat untuk produk kedua. Produk
                                berkualitas tinggi dengan harga terjangkau.</p>
                            <a href="detailproduk.html"
                                class="block text-center bg-[#4caf50] text-white font-bold py-2 rounded-md mt-auto transition-colors duration-300 hover:bg-[#218838]">Detail
                                Produk</a>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
                        <img src="https://placehold.co/600x400/4ade80/ffffff?text=Produk+3" alt="Gambar Produk 3"
                            class="w-full h-52 object-cover">
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-xl font-semibold mb-2">Nama Produk Tiga</h3>
                            <p class="text-gray-600 text-sm mb-4 flex-grow">Deskripsi singkat untuk produk ketiga.
                                Dibuat dengan bahan-bahan pilihan terbaik.</p>
                            <a href="detailproduk.html"
                                class="block text-center bg-[#4caf50] text-white font-bold py-2 rounded-md mt-auto transition-colors duration-300 hover:bg-[#218838]">Detail
                                Produk</a>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
                        <img src="https://placehold.co/600x400/22c55e/ffffff?text=Produk+4" alt="Gambar Produk 4"
                            class="w-full h-52 object-cover">
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-xl font-semibold mb-2">Nama Produk Empat</h3>
                            <p class="text-gray-600 text-sm mb-4 flex-grow">Produk unggulan keempat dari anggota kami.
                                Sangat direkomendasikan untuk Anda coba.</p>
                            <a href="detailproduk.html"
                                class="block text-center bg-[#4caf50] text-white font-bold py-2 rounded-md mt-auto transition-colors duration-300 hover:bg-[#218838]">Detail
                                Produk</a>
                        </div>
                    </div>

                    <div
                        class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
                        <img src="https://placehold.co/600x400/16a34a/ffffff?text=Produk+5" alt="Gambar Produk 5"
                            class="w-full h-52 object-cover">
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-xl font-semibold mb-2">Nama Produk Lima</h3>
                            <p class="text-gray-600 text-sm mb-4 flex-grow">Produk unggulan kelima dari anggota kami.
                                Sangat direkomendasikan untuk Anda coba.</p>
                            <a href="detailproduk.html"
                                class="block text-center bg-[#4caf50] text-white font-bold py-2 rounded-md mt-auto transition-colors duration-300 hover:bg-[#218838]">Detail
                                Produk</a>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <footer class="bg-green-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-green-400 mb-4">Desa Bantengputih</h3>
                    <p class="text-gray-300 mb-4">
                        Desa Bantengputih adalah desa yang terletak di Kecamatan Karanggeneng, Kabupaten Lamongan,
                        Provinsi Jawa Timur. Desa ini memiliki visi untuk menjadi desa yang maju, mandiri, dan sejahtera
                        untuk seluruh warga.
                    </p>
                    <div class="flex space-x-4">
                        <a href="https://wa.me/6281331931077" target="_blank"
                            class="text-gray-300 hover:text-green-400 transition-colors duration-200">
                            <i class="fab fa-whatsapp text-2xl"></i>
                        </a>
                        <a href="https://facebook.com/#" target="_blank"
                            class="text-gray-300 hover:text-green-400 transition-colors duration-200">
                            <i class="fab fa-facebook text-2xl"></i>
                        </a>
                        <a href="mailto:admin@bantengputihlamongan.com"
                            class="text-gray-300 hover:text-green-400 transition-colors duration-200">
                            <i class="fas fa-envelope text-2xl"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-green-400 mb-4">Menu Utama</h4>
                    <ul class="space-y-2">
                        <li><a href="dashboard.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Beranda</a>
                        </li>
                        <li><a href="profil.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Profil</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-green-400 mb-4">Layanan</h4>
                    <ul class="space-y-2">
                        <li><a href="tabungan.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Tabungan</a>
                        </li>
                        <li><a href="produk.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Produk</a>
                        </li>
                        <li><a href="simpanan.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Simpanan</a>
                        </li>
                        <li><a href="transaksi.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">Transaksi</a>
                        </li>
                        <li><a href="shu.html"
                                class="text-gray-300 hover:text-green-400 transition-colors duration-200">SHU</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold text-green-400 mb-4">Kontak</h4>
                    <div class="space-y-3 text-gray-300">
                        <p class="flex items-start space-x-2">
                            <i class="fas fa-map-marker-alt mt-1"></i>
                            <span>Desa Bantengputih, Kecamatan Karanggeneng, Kabupaten Lamongan, Provinsi Jawa
                                Timur</span>
                        </p>
                        <p class="flex items-center space-x-2">
                            <i class="fas fa-phone"></i>
                            <span>+62 813 3193 1077</span>
                        </p>
                        <p class="flex items-center space-x-2">
                            <i class="fas fa-envelope"></i>
                            <span>admin@bantengputihlamongan.com</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="border-t border-green-700 mt-8 pt-8 text-center text-gray-300">
                <p>© 2025 Desa Bantengputih. Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        feather.replace();

        const navbarNav = document.querySelector('#navbarNav');
        const hamburgerMenu = document.querySelector('#hamburger-menu');

        hamburgerMenu.onclick = (e) => {
            // Mengubah posisi sidebar dari -right-full ke right-0
            navbarNav.classList.toggle('-right-full');
            navbarNav.classList.toggle('right-0');
            e.preventDefault();
        };

        const hamburger = document.querySelector('#hamburger-menu');
        document.addEventListener('click', function(e) {
            if (!hamburger.contains(e.target) && !navbarNav.contains(e.target)) {
                navbarNav.classList.remove('right-0');
                navbarNav.classList.add('-right-full');
            }
        });
    </script>
</body>

</html>
