<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tambah Produk</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-white min-h-screen flex flex-col">

  @include('Layout.menu')

  <!-- Header -->
<header class="bg-[#49A84E] text-white py-10 mt-20">
  <div class="max-w-6xl mx-auto px-4 text-center">
    <h1 class="text-4xl font-extrabold">Tambah Produk</h1>
  </div>
</header>


  <!-- Form -->
  <main class="max-w-3xl mx-auto px-4 mt-8 flex-grow">
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-6 rounded shadow-md space-y-4">
      @csrf

      <input type="text" name="name" placeholder="Nama Produk" class="border p-2 w-full rounded"/>
      <textarea name="description" placeholder="Deskripsi" class="border p-2 w-full rounded"></textarea>
      <input type="number" step="0.01" name="price" placeholder="Harga" class="border p-2 w-full rounded"/>
      <input type="number" name="stock" placeholder="Stok" class="border p-2 w-full rounded"/>

      <!-- Multiple Images -->
      <input type="file" name="images[]" class="border p-2 w-full rounded" multiple/>

      <!-- Cari NIK Penjual -->
      <div>
        <label class="font-semibold">NIK Penjual:</label>
        <div class="flex gap-2 mt-1">
          <input type="text" id="id_user" name="id_user" class="border p-2 flex-1 rounded" placeholder="Masukkan NIK"/>
          <button type="button" onclick="cariAnggota()" class="bg-[#49A84E] hover:bg-green-700 text-white px-4 rounded">Cari</button>
        </div>
      </div>

      <!-- Data Penjual -->
      <input type="text" id="nama_penjual" placeholder="Nama Penjual" class="border p-2 w-full rounded" readonly/>
      <input type="text" id="alamat_penjual" placeholder="Alamat Penjual" class="border p-2 w-full rounded" readonly/>
      <input type="text" id="hp_penjual" placeholder="Nomor HP Penjual" class="border p-2 w-full rounded" readonly/>

      <button type="submit" class="bg-[#49A84E] hover:bg-green-700 text-white px-6 py-2 rounded font-bold">Simpan</button>
    </form>
  </main>

  <script>
    function cariAnggota() {
      const id_user = document.getElementById('id_user').value;
      axios.get(`/anggota/search/${id_user}`)
        .then(res => {
          document.getElementById('nama_penjual').value = res.data.nama || '';
          document.getElementById('alamat_penjual').value = res.data.alamat || '';
          document.getElementById('hp_penjual').value = res.data.no_hp || '';
        })
        .catch(() => alert('Data anggota tidak ditemukan'));
    }
  </script>

</body>
</html>
