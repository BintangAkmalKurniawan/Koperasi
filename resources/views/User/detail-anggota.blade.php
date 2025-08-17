<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Detail Anggota - {{ $item->nama }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<script>
    let edit = false;

    function toggleEdit() {
        edit = !edit;
        const nikShow = document.getElementById('nikShow');
        const nikInput = document.getElementById('nikInput');
        const namaShow = document.getElementById('namaShow');
        const namaInput = document.getElementById('namaInput');
        const alamatShow = document.getElementById('alamatShow');
        const alamatInput = document.getElementById('alamatInput');
        const noHpShow = document.getElementById('noHpShow');
        const noHpInput = document.getElementById('noHpInput');
        const btnEdit = document.getElementById('btnEdit');
        const elementsToShow = [nikShow, namaShow, alamatShow, noHpShow];
        const elementsToHide = [nikInput, namaInput, alamatInput, noHpInput];
        if (edit) {
            elementsToShow.forEach(el => el.style.display = 'none');
            elementsToHide.forEach(el => el.classList.remove('hidden'));
            btnEdit.textContent = 'Batal';
        } else {
            elementsToShow.forEach(el => el.style.display = 'block');
            elementsToHide.forEach(el => el.classList.add('hidden'));
            btnEdit.textContent = 'Edit Profil';
        }
    }
</script>

<body class="relative overflow-y-auto bg-white min-h-screen">

    @include('Layout.menu')

    <div class="pt-24">
        <div class="px-10 md:px-20 lg:px-40 pb-10">
            <h2 class="text-[#15532E] text-2xl font-extrabold mb-8">Detail Anggota</h2>

            <form action="#" method="POST" class="flex flex-col lg:flex-row gap-x-12">
                @csrf
                <div class="w-full lg:w-1/4 flex flex-col gap-y-5 mb-8 lg:mb-0">
                    <div
                        class="relative bg-white w-full h-[391px] rounded-xl shadow-[14px_14px_34px_14px_rgba(0,0,0,0.18)] flex flex-col items-center justify-center p-5">
                        <img src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('icon/akun.png') }}"
                            alt="Foto Anggota" class="w-40 h-40 rounded-full object-cover" />
                    </div>
                    <button type="button" id="btnEdit" onclick="toggleEdit()"
                        class="w-full bg-[#49A84E] h-[49px] rounded-lg text-white font-bold text-lg">
                        Edit Profil
                    </button>
                    <button type="button" class="w-full bg-red-500 h-[49px] rounded-lg text-white font-bold text-lg">
                        Hapus Profil
                    </button>
                </div>

                <div class="rounded-xl w-full lg:w-3/4">
                    <div id="detail-anggota-wrapper"
                        class="relative bg-white w-full shadow-lg min-h-[391px] rounded-xl border-2 border-[#49A84E] p-6 space-y-4">
                        <div>
                            <p class="font-bold text-xl text-[#49A84E]">NIK</p>
                            <p class="font-bold text-lg" id="nikShow">{{ $item->id_user }}</p>
                            <input type="text" id="nikInput" name="id_user"
                                class="hidden w-full mt-1 px-4 py-2 border-2 rounded-lg" value="{{ $item->id_user }}"
                                readonly>
                        </div>
                        <div>
                            <p class="font-bold text-xl text-[#49A84E]">Nama</p>
                            <p class="font-bold text-lg" id="namaShow">{{ $item->nama }}</p>
                            <input type="text" id="namaInput" name="nama"
                                class="hidden w-full mt-1 px-4 py-2 border rounded-lg" value="{{ $item->nama }}">
                        </div>
                        <div>
                            <p class="font-bold text-xl text-[#49A84E]">Alamat</p>
                            <p class="font-bold text-lg" id="alamatShow">{{ $item->alamat }}</p>
                            <input type="text" id="alamatInput" name="alamat"
                                class="hidden w-full mt-1 px-4 py-2 border rounded-lg" value="{{ $item->alamat }}">
                        </div>
                        <div>
                            <p class="font-bold text-xl text-[#49A84E]">No Hp</p>
                            <p class="font-bold text-lg" id="noHpShow">{{ $item->no_hp }}</p>
                            <input type="text" id="noHpInput" name="no_hp"
                                class="hidden w-full mt-1 px-4 py-2 border rounded-lg" value="{{ $item->no_hp }}">
                        </div>
                    </div>
                </div>
            </form>

            <div class="mt-10 bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-xl font-extrabold text-[#15532E] mb-4">Riwayat Simpanan</h3>
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis
                                    Simpanan</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($item->riwayatSimpanan as $riwayat)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($riwayat->tanggal_transaksi)->format('d F Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium">
                                        {{ ucfirst($riwayat->jenis_simpanan) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right font-semibold text-green-700">
                                        Rp. {{ number_format($riwayat->jumlah, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-6 text-gray-500">Belum ada riwayat simpanan
                                        untuk anggota ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
