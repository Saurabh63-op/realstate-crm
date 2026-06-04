<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('followups', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $t->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
            $t->dateTime('followup_date');
            $t->enum('type', ['call','meeting','whatsapp','email','other'])->default('call');
            $t->text('note')->nullable();
            $t->boolean('is_completed')->default(false);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('followups'); }
};
