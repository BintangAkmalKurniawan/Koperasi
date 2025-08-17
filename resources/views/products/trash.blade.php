<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Trash Produk</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white min-h-screen flex flex-col">

  @include('Layout.menu')

  <!-- Header -->
  <header class="bg-[#49A84E] text-white py-10 mt-20">
    <div class="max-w-6xl mx-auto px-4 text-center">
      <h1 class="text-4xl font-extrabold">Trash Produk</h1>
    </div>
  </header>

  <!-- Grid Produk Trash -->
  <main class="max-w-6xl mx-auto px-4 mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 flex-grow">
    @forelse($products as $product)
      <div class="bg-white rounded-lg shadow-lg p-4 flex flex-col">
        @if($product->images->first())
          <img src="{{ asset('storage/' . $product->images->first()->path) }}"
               class="w-full h-40 object-cover rounded mb-2"/>
        @endif
        <h2 class="text-lg font-semibold">{{ $product->name }}</h2>
        <p class="text-gray-600 text-sm mb-2">
          {{ \Illuminate\Support\Str::limit($product->description, 100, '...') }}
        </p>
        <p class="text-gray-800 font-bold">Rp {{ number_format($product->price,0,',','.') }}</p>

{{-- <p class="text-sm text-red-600">
    Akan dihapus permanen dalam
    {{ max(0, 1 - \Carbon\Carbon::parse($product->deleted_at)->diffInMinutes(\Carbon\Carbon::now())) }} menit
</p> --}}


        <div class="mt-3 flex flex-wrap gap-2">
          <form action="{{ route('products.restore', $product->id) }}" method="POST">
            @csrf
            <button type="submit"
                    class="bg-green-500 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
              Pulihkan
            </button>
          </form>
          <form action="{{ route('products.forceDelete', $product->id) }}" method="POST"
                onsubmit="return confirm('Yakin hapus permanen produk ini?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
              Hapus Permanen
            </button>
          </form>
        </div>
      </div>
    @empty
      <p class="text-gray-600 col-span-full text-center">Tidak ada produk di Trash.</p>
    @endforelse
  </main>

</body>
</html>
