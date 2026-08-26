<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('builder','agent','customer') NOT NULL DEFAULT 'agent'");
        } else {
            Schema::table('users', function (Blueprint $t) {
                $t->string('role')->default('agent')->change();
            });
        }
    }

    public function down(): void {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('builder','agent') NOT NULL DEFAULT 'agent'");
        }
    }
};
