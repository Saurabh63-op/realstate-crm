<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('units', function (Blueprint $t) {
            $t->id();
            $t->foreignId('property_id')->constrained()->cascadeOnDelete();
            $t->string('unit_number');
            $t->integer('floor')->nullable();
            $t->string('block')->nullable();
            $t->enum('type', ['1BHK','2BHK','3BHK','4BHK','Villa','Plot']);
            $t->integer('size_sqft');
            $t->decimal('price', 14, 2);
            $t->enum('status', ['available','hold','sold'])->default('available')->index();
            $t->text('features')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('units'); }
};
