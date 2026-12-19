<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
$table->foreignId('user_id')->constrained();
$table->foreignId('pelanggan_id')->constrained();
$table->date('tanggal');
$table->string('status')->default('baru');
$table->decimal('total', 14, 2)->default(0);
$table->decimal('total_hpp', 14, 2)->default(0);
$table->decimal('margin', 14, 2)->default(0);
$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
