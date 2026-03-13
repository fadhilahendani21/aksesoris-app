<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->enum('kategori', ['High Heels','Cushion','Anting','Kalung','Gelang','Baju','Rok']);
            $table->decimal('harga', 12, 2);
            $table->integer('stok')->default(0);
            $table->enum('bundling', ['Tidak','Anting-Kalung-Gelang','Baju-Rok'])->default('Tidak');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};