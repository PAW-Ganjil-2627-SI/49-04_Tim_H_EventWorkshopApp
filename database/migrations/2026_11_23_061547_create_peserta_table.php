
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama', 100);
            $table->string('instansi', 100);
            $table->string('kontak', 20);
            $table->string('email', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};
