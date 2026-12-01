<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('kamar')) {
            Schema::create('kamar', function (Blueprint $table) {
                $table->increments('No');
                $table->string('Tipe _Kamar', 50);
                $table->string('Ukuran_Kamar', 50);
                $table->integer('Harga_sewa');
                $table->text('Fasilitas');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
