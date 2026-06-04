<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('site_visits', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $t->foreignId('property_id')->constrained()->cascadeOnDelete();
            $t->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
            $t->dateTime('visit_date');
            $t->enum('status', ['scheduled','completed','cancelled'])->default('scheduled')->index();
            $t->text('feedback')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('site_visits'); }
};
