<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Daftar Produk</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white min-h-screen flex flex-col">
  
  @include('Layout.menu')

  <!-- Header -->
<header class="bg-[#49A84E] text-white py-10 mt-20">
  <div class="max-w-6xl mx-auto px-4 text-center">
    <h1 class="text-4xl font-extrabold mb-4">Daftar Produk</h1>
    <form method="GET" action="{{ route('products.index') }}" class="max-w-md mx-auto">
    </form>
  </div>
</header>


  <!-- Action Buttons -->
  <div class="max-w-6xl mx-auto px-4 mt-6 flex flex-wrap gap-4">
    <a href="{{ route('products.create') }}" class="bg-[#49A84E] hover:bg-green-700 text-white font-bold py-2 px-5 rounded-md shadow-md">
      + Tambah Produk
    </a>
    <a href="{{ route('products.trash') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-5 rounded-md shadow-md">
      Trash Produk
    </a>
  </div>

  <!-- Product Grid -->
  <main class="max-w-6xl mx-auto px-4 mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 flex-grow">
    @forelse($products as $product)
      <div class="bg-white rounded-lg shadow-lg p-4 flex flex-col">
        @if($product->images->first())
          <img src="{{ asset('storage/' . $product->images->first()->path) }}" class="w-full h-40 object-cover rounded mb-2"/>
        @endif
        <h2 class="text-lg font-semibold">{{ $product->name }}</h2>
        <p class="text-gray-600 text-sm mb-2">{{ \Illuminate\Support\Str::limit($product->description, 100, '...') }}</p>
        <p class="text-gray-800 font-bold">Rp {{ number_format($product->price,0,',','.') }}</p>
        <p class="text-sm text-gray-600">Stok: {{ $product->stock }}</p>

        <div class="mt-3 flex flex-wrap gap-2">
          <a href="{{ route('products.show', $product->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">Detail</a>
          <a href="{{ route('products.edit', $product->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">Edit</a>
          <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Hapus</button>
          </form>
        </div>
      </div>
    @empty
      <p class="text-gray-600 col-span-full">Belum ada produk.</p>
    @endforelse
  </main>

</body>
</html>
