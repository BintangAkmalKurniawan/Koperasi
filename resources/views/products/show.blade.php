<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Detail Produk</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white min-h-screen flex flex-col">

  @include('Layout.menu')

  <!-- Header -->
  <header class="bg-[#49A84E] text-white py-10 mt-20">
    <div class="max-w-6xl mx-auto px-4 text-center">
      <h1 class="text-4xl font-extrabold">Detail Produk</h1>
    </div>
  </header>

  <!-- Konten -->
  <main class="max-w-4xl mx-auto px-4 mt-8 bg-white p-6 rounded shadow-md space-y-4 flex-grow">
    <h2 class="text-2xl font-bold">{{ $product->name }}</h2>

    <!-- Gambar Produk -->
    @if($product->images->count())
      <div class="flex flex-wrap gap-3">
        @foreach($product->images as $img)
          <img src="{{ asset('storage/' . $img->path) }}" class="w-32 h-32 object-cover rounded shadow-sm"/>
        @endforeach
      </div>
    @endif

    <!-- Detail -->
    <div class="space-y-1">
      <p><span class="font-semibold">Deskripsi:</span> {{ $product->description }}</p>
      <p><span class="font-semibold">Harga:</span> Rp {{ number_format($product->price,0,',','.') }}</p>
      <p><span class="font-semibold">Stok:</span> {{ $product->stock }}</p>
    </div>

    <!-- Data Penjual -->
    <section class="mt-4">
      <h3 class="text-xl font-semibold mb-2">Data Penjual</h3>
      <p><span class="font-semibold">NIK:</span> {{ $product->anggota->id_user }}</p>
      <p><span class="font-semibold">Nama:</span> {{ $product->anggota->nama }}</p>
      <p><span class="font-semibold">Alamat:</span> {{ $product->anggota->alamat }}</p>
      <p><span class="font-semibold">No HP:</span> {{ $product->anggota->no_hp }}</p>
    </section>

    <!-- Tombol -->
    <div class="pt-4">
      <a href="{{ route('products.index') }}"
         class="bg-[#49A84E] hover:bg-green-700 text-white px-6 py-2 rounded font-bold inline-block">
        Kembali
      </a>
    </div>
  </main>

</body>
</html>
