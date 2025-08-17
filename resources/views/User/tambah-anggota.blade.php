<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Dashboard Koperasi - Tambah Anggota</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="relative overflow-x-hidden bg-white min-h-screen">

    {{-- The menu section is unchanged --}}
    <div class="fixed flex w-full h-[74px] bg-white z-30 shadow-lg justify-between gap-2 pl-10 pr-10">
        <div class="flex items-center gap-5 text-[#15532E] font-extrabold text-[18px]">
            <img class="cursor-pointer" src="/icon/back.png" alt="Kembali" onclick="window.history.back()">
            BANTENGPUTIH
        </div>
        <div id="menu" class="text-[#15532E] text-[18px] pt-4 ml-[300px]">
            <div class="w-full flex flex-wrap justify-center gap-x-[60px]">
                <div class="h-[43px] flex items-center justify-center gap-2">
                    <img class="w-5" src="/icon/akun.png" alt="">
                    <a class="text-green-900 text-[20px] cursor-pointer hover:text-[#49A84E]">Akun</a>
                </div>
                <div class="h-[43px] flex items-center justify-center gap-2">
                    <img class="w-5" src="/icon/tabungan.png" alt="">
                    <a class="text-green-900 text-[20px] cursor-pointer hover:text-[#49A84E]">Tabungan</a>
                </div>
                <div class="h-[43px] flex items-center justify-center gap-2">
                    <img class="w-5" src="/icon/produk.png" alt="">
                    <a class="text-green-900 text-[20px] cursor-pointer hover:text-[#49A84E]">Produk</a>
                </div>
                <div class="h-[43px] flex items-center justify-center gap-2">
                    <img class="w-5" src="/icon/simpanan.png" alt="">
                    <a class="text-green-900 text-[20px] cursor-pointer hover:text-[#49A84E]">Simpanan</a>
                </div>
                <div class="h-[43px] flex items-center justify-center gap-2">
                    <img class="w-5" src="/icon/jual-beli.png" alt="">
                    <a class="text-green-900 text-[20px] cursor-pointer hover:text-[#49A84E]">Jual Beli</a>
                </div>
                <div class="h-[43px] flex items-center justify-center gap-2">
                    <img class="w-5" src="/icon/shu.png" alt="">
                    <a class="text-green-900 text-[20px] cursor-pointer hover:text-[#49A84E]">SHU</a>
                </div>
            </div>
        </div>
        <div class="text-[#15532E] text-[18px] pt-4">
            <div class="w-full flex flex-wrap justify-center gap-x-[80px]">
                <div class="h-[43px] flex items-center justify-center gap-5">
                    <a class="hidden text-green-900 text-[20px] cursor-pointer hover:text-[#49A84E]">Bintang Akmal
                        Kurniawan</a>
                    <img class="w-10" src="/icon/akun.png" alt="">
                </div>
            </div>
        </div>
    </div>


    <div class="absolute top-[114px] left-[180px] transform text-[#15532E] text-[25px] font-extrabold z-10">
        Tambah Anggota
    </div>

    <div class="absolute top-[190px] left-[180px] w-full flex flex-wrap gap-x-[100px] z-20 pb-20">
        <form class="flex flex-wrap gap-x-[100px]" id="form-anggota" action="{{ route('anggota.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-row">
                <div
                    class="relative bg-white w-[328px] h-[491px] rounded-xl shadow-[14px_14px_34px_14px_rgba(0,0,0,0.18)] flex flex-col items-center justify-between p-5">
                    <div class="flex-grow flex items-center justify-center w-full h-full">
                        <img id="preview-profil" src="/icon/akun.png" alt="Foto Profil"
                            class="max-w-full max-h-full object-contain rounded-lg" />
                    </div>
                    <label for="foto-profil" class="cursor-pointer w-full mt-4">
                        <div
                            class="bg-[#49A84E] w-full h-[49px] rounded-lg flex items-center justify-center hover:bg-[#3e9444]">
                            <p class="text-white font-bold text-[20px]">Upload Foto Profil</p>
                        </div>
                    </label>
                </div>
                {{-- FIXED: Changed name="foto_profil" to name="foto" --}}
                <input type="file" name="foto" id="foto-profil" accept="image/*" class="hidden"
                    onchange="previewFoto(event, 'preview-profil')" />
            </div>

            {{-- The form input section is unchanged --}}
            <div
                class="relative bg-white w-[828px] h-auto rounded-xl shadow-[14px_14px_34px_14px_rgba(0,0,0,0.10)] p-2">
                <div class="px-10 pt-2 pb-2 space-y-6">
                    <div>
                        <label class="font-bold text-[17px] text-green-800" for="id_user">Nomor Induk Kependudukan
                            (NIK)</label>
                        <input type="text" id="id_user" name="id_user" placeholder="NIK 16 Digit"
                            value="{{ old('id_user') }}"
                            class="w-full mt-1 px-4 py-2 border rounded-lg text-[18px] font-medium focus:outline-none focus:ring-2 focus:ring-[#49A84E] @error('id_user') border-red-500 @enderror" />
                        @error('id_user')
                            <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="font-bold text-[17px] text-green-800" for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Nama Lengkap"
                            value="{{ old('nama') }}"
                            class="w-full mt-1 px-4 py-2 border rounded-lg text-[18px] font-medium focus:outline-none focus:ring-2 focus:ring-[#49A84E] @error('nama') border-red-500 @enderror" />
                        @error('nama')
                            <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="font-bold text-[17px] text-green-800" for="alamat">Alamat Lengkap</label>
                        <input type="text" id="alamat" name="alamat" placeholder="Alamat Lengkap"
                            value="{{ old('alamat') }}"
                            class="w-full mt-1 px-4 py-2 border rounded-lg text-[18px] font-medium focus:outline-none focus:ring-2 focus:ring-[#49A84E] @error('alamat') border-red-500 @enderror" />
                        @error('alamat')
                            <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="font-bold text-[17px] text-green-800" for="no_hp">No HP</label>
                        <input type="tel" id="no_hp" name="no_hp" placeholder="No HP"
                            value="{{ old('no_hp') }}"
                            class="w-full mt-1 px-4 py-2 border rounded-lg text-[18px] font-medium focus:outline-none focus:ring-2 focus:ring-[#49A84E] @error('no_hp') border-red-500 @enderror" />
                        @error('no_hp')
                            <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="font-bold text-[17px] text-green-800" for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Username"
                            value="{{ old('username') }}"
                            class="w-full mt-1 px-4 py-2 border rounded-lg text-[18px] font-medium focus:outline-none focus:ring-2 focus:ring-[#49A84E] @error('username') border-red-500 @enderror" />
                        @error('username')
                            <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="font-bold text-[17px] text-green-800" for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Password"
                            class="w-full mt-1 px-4 py-2 border rounded-lg text-[18px] font-medium focus:outline-none focus:ring-2 focus:ring-[#49A84E] @error('password') border-red-500 @enderror" />
                        @error('password')
                            <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="font-bold text-[17px] text-green-800" for="password_confirmation">Konfirmasi
                            Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Konfirmasi Password"
                            class="w-full mt-1 px-4 py-2 border rounded-lg text-[18px] font-medium focus:outline-none focus:ring-2 focus:ring-[#49A84E]" />
                        <p id="infoPassword" class="text-sm mt-1 h-3"></p>
                    </div>

                    <div id="button-wrapper" class="flex mt-8 gap-x-[160px] justify-center items-center">
                        <button id="btn-submit" type="submit"
                            class="bg-[#49A84E] w-[328px] h-[49px] rounded-lg flex items-center justify-center shadow-[14px_14px_34px_14px_rgba(0,0,0,0.10)] gap-2 font-bold text-[20px] text-white hover:bg-green-700 transition">
                            Daftar
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>


    <script>
        function previewFoto(event, previewElementOrId) {
            const input = event.target;
            const preview = typeof previewElementOrId === 'string' ?
                document.getElementById(previewElementOrId) :
                previewElementOrId;

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // FIXED: Corrected element IDs
        const passwordInput = document.getElementById('password');
        const konfirmasiPasswordInput = document.getElementById('password_confirmation');
        const infoPassword = document.getElementById('infoPassword');

        function periksaKecocokanPassword() {
            const passwordValue = passwordInput.value;
            const konfirmasiPasswordValue = konfirmasiPasswordInput.value;
            if (konfirmasiPasswordValue.length === 0) {
                infoPassword.textContent = '';
                return;
            }
            if (passwordValue === konfirmasiPasswordValue) {
                infoPassword.textContent = '✅ Password cocok';
                infoPassword.style.color = 'green';
            } else {
                infoPassword.textContent = '❌ Password tidak cocok';
                infoPassword.style.color = 'red';
            }
        }
        passwordInput.addEventListener('input', periksaKecocokanPassword);
        konfirmasiPasswordInput.addEventListener('input', periksaKecocokanPassword);
    </script>
</body>

</html>
