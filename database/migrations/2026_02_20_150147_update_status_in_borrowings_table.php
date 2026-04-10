<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('borrowings', function (Blueprint $table) {
        // Kita ubah kolom status agar bisa menerima nilai baru
        // Pastikan menyertakan status lama (borrowed, returned) dan baru (pending, rejected)
        $table->enum('status', ['pending', 'borrowed', 'returned', 'rejected'])
              ->default('pending')
              ->change();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            //
        });
    }
};
