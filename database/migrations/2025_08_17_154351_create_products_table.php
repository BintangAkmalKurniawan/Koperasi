<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name'); // Nama produk
            $table->text('description')->nullable(); // Deskripsi produk
            $table->decimal('price', 12, 2); // Harga produk
            $table->integer('stock'); // Stok produk
            $table->unsignedBigInteger('thumbnail_id')->nullable(); // gambar utama
            $table->string('id_user'); // Foreign key ke anggota

            $table->timestamps(); // created_at & updated_at
            $table->softDeletes('deleted_at'); // deleted_at untuk soft delete

            // Foreign key constraint
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
        });
    }
    public function down(): void
    {
        // Drop foreign key dulu sebelum drop table
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
        });
        Schema::dropIfExists('products');
    }
};
