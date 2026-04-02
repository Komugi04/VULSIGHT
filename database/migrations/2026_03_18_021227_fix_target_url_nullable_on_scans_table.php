<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // SQLite: recreate table without NOT NULL on target_url
        DB::statement('PRAGMA foreign_keys=OFF');
        DB::statement('CREATE TABLE scans_temp AS SELECT * FROM scans');
        DB::statement('DROP TABLE scans');
        DB::statement('CREATE TABLE scans AS SELECT * FROM scans_temp');
        DB::statement('DROP TABLE scans_temp');
        DB::statement('PRAGMA foreign_keys=ON');
    }
    public function down(): void {}
};
