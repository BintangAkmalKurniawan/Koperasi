<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail SHU Koperasi - Tailwind CSS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <header class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Detail SHU Periode 2024</h1>
            <a href="{{ route('shu.index') }}" class="text-indigo-600 hover:text-indigo-900">&larr; Kembali ke List
                SHU</a>
        </header>

        <main>
            <div class="bg-white shadow-sm ring-1 ring-gray-900/5 sm:rounded-xl p-6">
                <h2 class="text-xl font-semibold leading-6 text-gray-900 mb-4">Daftar Penerima SHU</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Anggota
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SHU Diterima
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">Bintang Akmal Kurniawan</td>
                                <td class="px-6 py-4 text-sm text-gray-500">Rp 500.000</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">Jin Korin</td>
                                <td class="px-6 py-4 text-sm text-gray-500">Rp 350.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
