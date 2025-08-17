<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Dashboard Koperasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="relative overflow-x-hidden overflow-y-auto bg-white min-h-screen">
    <!-- Gambar Background -->
    <div class="fixed flex w-full h-[74px] bg-white z-20 shadow-lg justify-between gap-2 pt-5 pl-10 pr-10">
        <!-- Logo -->
        <div class="pt-1 text-[#15532E] font-extrabold text-[18px]">
            BANTENGPUTIH
        </div>
        <div class="text-[#15532E] text-[18px]">
            <div class="w-full flex flex-wrap justify-center gap-x-[80px]">
                <div class="h-[43px] flex items-center justify-center gap-5">
                    <a class="text-green-900 text-[20px] cursor-pointer hover:text-[#49A84E]">Bintang Akmal Kurniawan
                    </a>
                    <img class="w-10" src="/icon/akun.png" alt="">
                </div>

            </div>
        </div>
    </div>

    <!-- Judul -->
    <div class="absolute top-[104px] left-1/2 transform -translate-x-1/2 text-black text-[45px] font-extrabold z-5 ">
        Main Menu Koperasi
    </div>

    <!-- Cards Menu 1-->
    <div class="absolute top-[250px] left-0 w-full flex flex-wrap justify-center gap-x-[100px] gap-y-20 z-10 pb-20">
        <a href="/daftar-anggota"
            class="relative bg-white w-[228px] h-[291px] rounded-xl shadow-[14px_14px_34px_14px_rgba(0,0,0,0.18)] ring-1 ring-white/[0.05] flex flex-col items-center justify-between p-5 group
           transform transition-all duration-300 hover:scale-105 hover:shadow-[20px_20px_40px_14px_rgba(0,0,0,0.25)]">

            <div class="flex-grow flex items-center ml-5 justify-center">
                <img src="/icon/akun.png" alt="Icon Simpanan" class="w-[130px] h-[130px] object-contain mr-5" />
            </div>
            <div class="bg-[#49A84E] w-[193px] h-[43px] rounded-md flex items-center justify-center">
                <span class="text-white font-extrabold text-[20px]">Akun</span>
            </div>
        </a>
        <a href="/daftar-anggota"
            class="relative bg-white w-[228px] h-[291px] rounded-xl shadow-[14px_14px_34px_14px_rgba(0,0,0,0.18)] ring-1 ring-white/[0.05] flex flex-col items-center justify-between p-5 group
           transform transition-all duration-300 hover:scale-105 hover:shadow-[20px_20px_40px_14px_rgba(0,0,0,0.25)]">
            <div class="flex-grow flex items-center justify-center">
                <img src="/icon/tabungan.png" alt="Icon Simpanan" class="w-[130px] h-[130px] object-contain" />
            </div>
            <div class="bg-[#49A84E] w-[193px] h-[43px] rounded-md flex items-center justify-center">
                <span class="text-white font-extrabold text-[20px]">Tabungan</span>
            </div>
        </a>
        <a href="/daftar-anggota"
            class="relative bg-white w-[228px] h-[291px] rounded-xl shadow-[14px_14px_34px_14px_rgba(0,0,0,0.18)] ring-1 ring-white/[0.05] flex flex-col items-center justify-between p-5 group
           transform transition-all duration-300 hover:scale-105 hover:shadow-[20px_20px_40px_14px_rgba(0,0,0,0.25)]">
            <div class="flex-grow flex items-center justify-center">
                <img src="/icon/produk.png" alt="Icon Simpanan" class="w-[130px] h-[130px] object-contain" />
            </div>
            <div class="bg-[#49A84E] w-[193px] h-[43px] rounded-md flex items-center justify-center">
                <span class="text-white font-extrabold text-[20px]">Produk</span>
            </div>
        </a>
        <a href="/simpanan"
            class="relative bg-white w-[228px] h-[291px] rounded-xl shadow-[14px_14px_34px_14px_rgba(0,0,0,0.18)] ring-1 ring-white/[0.05] flex flex-col items-center justify-between p-5 group
           transform transition-all duration-300 hover:scale-105 hover:shadow-[20px_20px_40px_14px_rgba(0,0,0,0.25)]">
            <div class="flex-grow flex items-center ml-5 justify-center">
                <img src="/icon/simpanan.png" alt="Icon Simpanan" class="w-[130px] h-[130px] object-contain" />
            </div>
            <div class="bg-[#49A84E] w-[193px] h-[43px] rounded-md flex items-center justify-center">
                <span class="text-white font-extrabold text-[20px]">Simpanan</span>
            </div>
        </a>
        <a href="/daftar-anggota"
            class="relative bg-white w-[228px] h-[291px] rounded-xl shadow-[14px_14px_34px_14px_rgba(0,0,0,0.18)] ring-1 ring-white/[0.05] flex flex-col items-center justify-between p-5 group
           transform transition-all duration-300 hover:scale-105 hover:shadow-[20px_20px_40px_14px_rgba(0,0,0,0.25)]">
            <div class="flex-grow flex items-center justify-center">
                <img src="/icon/jual-beli.png" alt="Icon Simpanan" class="w-[130px] h-[130px] object-contain" />
            </div>
            <div class="bg-[#49A84E] w-[193px] h-[43px] rounded-md flex items-center justify-center">
                <span class="text-white font-extrabold text-[20px]">Jual Beli</span>
            </div>
        </a>
        <a href="/list-shu"
            class="relative bg-white w-[228px] h-[291px] rounded-xl shadow-[14px_14px_34px_14px_rgba(0,0,0,0.18)] ring-1 ring-white/[0.05] flex flex-col items-center justify-between p-5 group
           transform transition-all duration-300 hover:scale-105 hover:shadow-[20px_20px_40px_14px_rgba(0,0,0,0.25)]">
            <div class="flex-grow flex items-center justify-center">
                <img src="/icon/SHU.png" alt="Icon Simpanan" class="w-[130px] h-[130px] object-contain" />
            </div>
            <div class="bg-[#49A84E] w-[193px] h-[43px] rounded-md flex items-center justify-center">
                <span class="text-white font-extrabold text-[20px]">SHU</span>
            </div>
        </a>
    </div>

</body>

</html>
