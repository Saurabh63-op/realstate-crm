<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('property_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('property_id')->constrained()->cascadeOnDelete();
            $t->string('image_path');
            $t->boolean('is_featured')->default(false);
            $t->integer('order')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('property_images'); }
};
