<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::rename('sites', 'locations'); // ganti sesuai nama baru
    }

    public function down(): void
    {
        Schema::rename('locations', 'sites'); // rollback ke nama lama
    }
};
