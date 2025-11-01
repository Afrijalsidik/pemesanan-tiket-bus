<?php

use App\Models\Bus;
use App\Models\Route;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Route::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Bus::class)->constrained()->cascadeOnDelete();
            $table->date('waktu');
            $table->time('jam_berangkat');
            $table->decimal('harga', 10, 2);
            $table->integer('jumblah_kursi')->default(30);
            $table->enum('status', ['buka', 'tutup', 'jalan', 'selesai'])->default('buka');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
