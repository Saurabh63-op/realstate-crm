<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('properties', function (Blueprint $t) {
            $t->id();
            $t->foreignId('builder_id')->constrained('users')->cascadeOnDelete();
            $t->string('name');
            $t->text('description')->nullable();
            $t->string('location');
            $t->string('address');
            $t->decimal('latitude', 10, 7)->nullable();
            $t->decimal('longitude', 10, 7)->nullable();
            $t->integer('total_units')->default(0);
            $t->string('price_range')->nullable();
            $t->enum('status', ['active','inactive','sold_out'])->default('active')->index();
            $t->json('amenities')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('properties'); }
};
