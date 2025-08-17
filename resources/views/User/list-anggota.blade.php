<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Dashboard Koperasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="relative overflow-x-hidden overflow-y-auto bg-white min-h-screen">

    @include('Layout.menu')
    <div class="absolute top-[73px] left-0 w-full h-[205px] bg-[#49A84E] z-10"></div>

    <!-- Judul -->
    <div class="absolute top-[104px] left-1/2 transform -translate-x-1/2 text-white text-[45px] font-extrabold z-20 ">
        Daftar Keanggotaan
    </div>

    <!-- Input Search -->
    <div class="absolute top-[200px] left-1/2 transform -translate-x-1/2 z-20">
        <input type="text" placeholder="Cari anggota..."
            class="w-[400px] px-4 py-3 rounded-md shadow-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#49A84E]" />
    </div>

    <!-- Tombol Tambah Anggota -->
    <div class="absolute top-[320px] left-[80px] z-20">
        <a class="bg-[#49A84E] hover:bg-green-700 text-white text-[20px] font-bold py-2 px-5 rounded-md shadow-md"
            href="/tambah-anggota">
            + Tambah Anggota
        </a>
    </div>
    @include('User.component.anggota')

</body>


<script>
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
</script>

</body>

</html>
