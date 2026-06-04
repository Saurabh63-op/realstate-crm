<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $t->enum('milestone', ['booking','construction','possession']);
            $t->decimal('amount', 14, 2);
            $t->date('due_date');
            $t->date('paid_date')->nullable();
            $t->enum('status', ['pending','paid','overdue'])->default('pending')->index();
            $t->string('payment_method')->nullable();
            $t->string('transaction_id')->nullable();
            $t->text('remarks')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('payments'); }
};
