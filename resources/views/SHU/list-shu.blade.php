<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List SHU Koperasi (Admin) - Tailwind CSS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<script>
    let show = false;

    function showHideSHU() {
        show = !show;
        const containerRiwayat = document.getElementById('riwayatSHUShow');

        if (show) {
            containerRiwayat.classList.remove('hidden');
            setTimeout(() => {
                containerRiwayat.classList.remove('opacity-0', 'max-h-0');
                containerRiwayat.classList.add('opacity-100', 'max-h-[500px]');
            }, 10);
        } else {
            containerRiwayat.classList.remove('opacity-100', 'max-h-[500px]');
            containerRiwayat.classList.add('opacity-0', 'max-h-0');
            setTimeout(() => {
                containerRiwayat.classList.add('hidden');
            }, 500);
        }
    }

    function showHideSHUAnggota() {
        show = !show;
        const containerRiwayatAnggota = document.getElementById('riwayatSHUShowAnggota');

        if (show) {
            containerRiwayatAnggota.classList.remove('hidden');
            setTimeout(() => {
                containerRiwayatAnggota.classList.remove('opacity-0', 'max-h-0');
                containerRiwayatAnggota.classList.add('opacity-100', 'max-h-[500px]');
            }, 10);
        } else {
            containerRiwayatAnggota.classList.remove('opacity-100', 'max-h-[500px]');
            containerRiwayatAnggota.classList.add('opacity-0', 'max-h-0');
            setTimeout(() => {
                containerRiwayatAnggota.classList.add('hidden');
            }, 500);
        }
    }


    // document.addEventListener('DOMContentLoaded', () => {
    //     showPenjual();
    // });
</script>

<body class="bg-gray-100">

    <!-- Gambar Background -->
    @include('Layout.menu')

    <div class="absolute top-[104px] left-1/2 transform -translate-x-1/2 mx-auto w-full py-8 px-4 sm:px-6 lg:px-8">
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">SHU Koperasi <span class="text-green-600">Banteng
                    Putih</span></h1>
            <button type="button"
                class="inline-flex items-center gap-x-2 rounded-md bg-green-600 px-4 py-4 text-[19px] font-semibold text-white shadow-sm hover:bg-green-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                    <path
                        d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                </svg>
                Tambah Periode SHU
            </button>
        </header>

        <main>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-8">
                <div class="bg-white overflow-hidden shadow rounded-lg p-6 border border-green-600">
                    <p class="text-sm font-medium text-gray-500 truncate">Total SHU Tahun 2024</p>
                    <p class="mt-1 text-3xl font-semibold tracking-tight text-green-600">Rp 150.000.000</p>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6 border border-gray-600">
                    <p class="text-sm font-medium text-gray-500 truncate">Sudah Dibagikan</p>
                    <p class="mt-1 text-3xl font-semibold tracking-tight text-blue-500">Rp 120.000.000</p>
                </div>
                <div class="bg-white overflow-hidden shadow rounded-lg p-6 border border-gray-600">
                    <p class="text-sm font-medium text-gray-500 truncate">Sisa SHU</p>
                    <p class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">Rp 30.000.000</p>
                </div>
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl border border-gray-300 cursor-pointerx   "
                onclick="showHideSHU()">
                <button id="riwayatSHU" class="px-4 sm:px-6 lg:px-8 py-5 ">
                    <h2 class="text-xl font-semibold leading-6 text-gray-900">Riwayat SHU Koperasi</h2>
                </button>
                <div id="riwayatSHUShow"
                    class="overflow-x-auto hidden transition-all duration-500 ease-in-out opacity-0 max-h-0">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Periode</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total SHU</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jasa Modal</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jasa Usaha</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                <th scope="col" class="relative px-6 py-3"><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tahun 2024
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp 150.000.000</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp 37.500.000</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp 82.500.000</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20">Proses</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-indigo-600 hover:text-indigo-900">Lihat Detail</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tahun 2023
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp 125.000.000</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp 31.250.000</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp 68.750.000</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Dibagikan</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-indigo-600 hover:text-indigo-900">Lihat Detail</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tahun 2022
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp 98.000.000</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp 24.500.000</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp 53.900.000</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Dibagikan</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-indigo-600 hover:text-indigo-900">Lihat Detail</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl border border-gray-300 cursor-pointerx mt-10"
                onclick="showHideSHUAnggota()">
                <button id="riwayatSHU" class="px-4 sm:px-6 lg:px-8 py-5 ">
                    <h2 class="text-xl font-semibold leading-6 text-gray-900">Riwayat SHU Anggota</h2>
                </button>
                <div id="riwayatSHUShowAnggota"
                    class="overflow-x-auto hidden transition-all duration-500 ease-in-out opacity-0 max-h-0">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Anggota</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total Simpanan</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total Belanja</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    SHU Jasa Modal</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    SHU Jasa Usaha</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total Usaha Diterima</th>
                                <th scope="col" class="relative px-2 py-3"><span class="sr-only">Aksi</span></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($anggota as $item)
                                <tr>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $item['nama'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $item['total_simpanan'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $item['total_belanja'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $item['SHU_jasa_modal'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $item['SHU_jasa_usaha'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $item['total_SHU_diterima'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="#" class="text-indigo-600 hover:text-indigo-900">Lihat
                                            Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>

</html>
