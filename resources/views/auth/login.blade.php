<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Koperasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="relative overflow-x-hidden overflow-y-auto bg-[#49A84E] min-h-screen">

    <div class="absolute left-0 w-full h-[74px] bg-white z-10 shadow-lg">
        <div class="absolute top-[20px] left-[55px] text-[#15532E] font-extrabold text-[18px]">
            BANTENGPUTIH
        </div>
    </div>

    <div class="absolute top-[94px] left-1/2 transform -translate-x-1/2 text-white text-[45px] font-extrabold z-20 ">
        Masuk
    </div>

    <div class="absolute top-[180px] left-0 w-full flex flex-wrap justify-center gap-x-[100px] gap-y-6 z-20">
        <div
            class="relative bg-white w-[428px] h-auto rounded-xl shadow-[14px_14px_34px_14px_rgba(0,0,0,0.18)] ring-1 ring-white/[0.05] flex flex-col items-center p-5">
            <div class="flex items-center justify-center mt-5">
                <img src="/icon/akun.png" alt="Icon Login" class="w-[130px] h-[130px] object-contain" />
            </div>

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-8 py-3 rounded relative w-full mt-4"
                    role="alert">
                    <strong class="font-bold">Login Gagal!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <form class="w-full flex flex-col items-center gap-4 px-4 pb-5 pt-5" action="{{ route('loginCheck') }}"
                method="POST">
                @csrf
                <input type="text" placeholder="Username" name="username" id="username"
                    class="w-full border border-gray-400 rounded-md px-4 py-5 focus:outline-none focus:ring-2 focus:ring-[#49A84E]" />
                <input type="password" placeholder="Password" name="password" id="password"
                    class="w-full border border-gray-400 rounded-md px-4 py-5 focus:outline-none focus:ring-2 focus:ring-[#49A84E]" />

                <button type="submit"
                    class="bg-[#49A84E] w-full h-[43px] rounded-md flex items-center justify-center hover:bg-green-700 transition duration-300 mt-5">
                    <span class="text-white font-extrabold text-[20px]">Masuk</span>
                </button>

            </form>
        </div>
    </div>
</body>

</html>
