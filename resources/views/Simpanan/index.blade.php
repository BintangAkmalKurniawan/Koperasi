<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Simpanan</title>
</head>

<body class="bg-gray-100">
    @include('layout.menu')
    <div class="absolute top-[70px] left-1/2 transform -translate-x-1/2 mx-auto w-full py-8 px-4 sm:px-6 lg:px-8">
        <div class="p-6 w-full mx-auto">
            <h1 class="text-3xl font-bold text-green-800 mb-8">Simpanan Koperasi</h1>

            <div class="flex gap-4 mb-6">
                <span class="flex items-center gap-2">
                    <span class="w-4 h-4 bg-red-600 rounded"></span> Belum Lunas/Bayar
                </span>
                <span class="flex items-center gap-2">
                    <span class="w-4 h-4 bg-green-600 rounded"></span> Lunas
                </span>
            </div>

            <div class="flex justify-between mb-6">
                <div class="flex gap-2">
                    <select
                        class="border border-green-300 bg-white rounded px-3 py-2 focus:ring-2 focus:ring-green-400">
                        <option>Semua Status</option>
                        <option>Lunas</option>
                        <option>Belum Bayar</option>
                    </select>
                </div>
                <input type="text" placeholder="Cari anggota..."
                    class="border border-green-300 bg-white rounded px-3 py-2 focus:ring-2 focus:ring-green-400" />
            </div>

            <div class="overflow-x-auto shadow-lg rounded-lg">
                <table class="min-w-full border text-sm border-green-200">
                    <thead class="bg-green-600 text-white">
                        <tr class="text-[18px]">
                            <th class="border px-2 py-4">No</th>
                            <th class="border px-4 py-4">Nama Anggota</th>
                            <th class="border py-4">Simpanan Pokok</th>
                            <th class="border py-4">Simpanan Wajib</th>
                            <th class="border py-4">Simpanan Sukarela</th>
                            <th class="border py-4">Status</th>
                            <th class="border py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-[15px]">
                        @forelse ($simpananData as $data)
                            <tr class="bg-white hover:bg-green-50 transition">
                                <td class="border px-4 py-2 text-center">{{ $loop->iteration }}</td>
                                <td class="border px-4 py-2">{{ $data->user->nama }}</td>
                                <td
                                    class="border px-4 py-2 text-center font-semibold {{ $data->status_pokok == 'Lunas' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $data->status_pokok }}
                                </td>
                                <td
                                    class="border px-4 py-2 text-center font-semibold {{ $data->status_wajib == 'Lunas' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $data->status_wajib }}
                                </td>
                                <td class="border px-4 py-2 text-center">Rp
                                    {{ number_format($data->total_sukarela, 0, ',', '.') }}</td>
                                <td class="border px-4 py-2 text-center">
                                    <span
                                        class="px-2 py-1 rounded text-xs font-semibold {{ $data->status_umum == 'Lunas' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $data->status_umum }}
                                    </span>
                                </td>
                                <td class="border py-2 text-center">
                                    <button
                                        class="bg-cyan-500 text-white px-3 py-1 rounded mr-2 hover:bg-cyan-600 transition btn-bayar"
                                        data-id-user="{{ $data->id_user }}"
                                        data-nama-user="{{ $data->user->nama }}">Bayar</button>
                                    <a href="{{ route('anggota.show', ['id' => $data->id_user]) }}"
                                        class="bg-gray-300 px-3 py-1 rounded hover:bg-gray-400 transition">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">Tidak ada data simpanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
            <h2 class="text-xl font-bold mb-2">Form Pembayaran</h2>
            <p class="mb-4 text-gray-600">untuk: <strong id="namaUserModal"></strong></p>

            <form id="paymentForm" action="{{ route('simpanan.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id_user" id="idUserModal">

                <div class="mb-4">
                    <label for="paymentType" class="block text-sm font-medium">Jenis Pembayaran</label>
                    <select name="jenis_simpanan" id="paymentType" class="w-full border px-3 py-2 rounded mt-1">
                        <option value="wajib">Simpanan Wajib</option>
                        <option value="pokok">Simpanan Pokok</option>
                        <option value="sukarela">Simpanan Sukarela</option>
                    </select>
                </div>

                <div id="infoWajib" class="mb-4 bg-blue-50 p-3 rounded-lg border border-blue-200">
                    <label class="block text-sm font-medium">Nominal Simpanan Wajib</label>
                    <input type="number" class="w-full border px-3 py-2 rounded mt-1 bg-gray-100"
                        value="{{ $wajibPerBulan }}" readonly />
                </div>

                <div class="mb-4">
                    <label for="jumlahBayar" class="block text-sm font-medium">Nominal Pembayaran</label>
                    <input type="number" name="jumlah" id="jumlahBayar" class="w-full border px-3 py-2 rounded mt-1"
                        required />
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" id="cancelBtn"
                        class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</button>
                    <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Bayar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById("paymentModal");
        const cancelBtn = document.getElementById("cancelBtn");
        const bayarButtons = document.querySelectorAll(".btn-bayar");

        const namaUserModal = document.getElementById("namaUserModal");
        const idUserModal = document.getElementById("idUserModal");
        const jumlahBayarInput = document.getElementById("jumlahBayar");
        const paymentTypeSelect = document.getElementById("paymentType");
        const wajibPerBulan = {{ $wajibPerBulan }};

        bayarButtons.forEach(btn => {
            btn.addEventListener("click", () => {
                const idUser = btn.getAttribute('data-id-user');
                const namaUser = btn.getAttribute('data-nama-user');

                namaUserModal.textContent = namaUser;
                idUserModal.value = idUser;
                paymentTypeSelect.value = 'wajib';
                jumlahBayarInput.value = wajibPerBulan;
                jumlahBayarInput.readOnly = true;

                modal.classList.remove("hidden");
            });
        });

        paymentTypeSelect.addEventListener('change', function() {
            if (this.value === 'wajib') {
                jumlahBayarInput.value = wajibPerBulan;
                jumlahBayarInput.readOnly = true;
            } else {
                jumlahBayarInput.value = '';
                jumlahBayarInput.readOnly = false;
                jumlahBayarInput.focus();
            }
        });

        function closeModal() {
            modal.classList.add("hidden");
        }

        cancelBtn.addEventListener("click", closeModal);
        modal.addEventListener("click", (e) => {
            if (e.target === modal) closeModal();
        });
    </script>
</body>

</html>
