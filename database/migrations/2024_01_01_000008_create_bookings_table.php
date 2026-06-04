<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $t->foreignId('property_id')->constrained()->cascadeOnDelete();
            $t->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $t->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
            $t->string('booking_number')->unique();
            $t->decimal('total_amount', 14, 2);
            $t->decimal('paid_amount', 14, 2)->default(0);
            $t->date('booking_date');
            $t->enum('status', ['pending','confirmed','cancelled'])->default('pending')->index();
            $t->timestamps();
            $t->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('bookings'); }
};
