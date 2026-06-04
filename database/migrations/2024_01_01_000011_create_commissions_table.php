<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('commissions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $t->decimal('percentage', 5, 2);
            $t->decimal('amount', 14, 2);
            $t->enum('status', ['pending','paid'])->default('pending')->index();
            $t->date('paid_date')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('commissions'); }
};
