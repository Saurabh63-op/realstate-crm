<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('leads', function (Blueprint $t) {
            $t->id();
            $t->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('client_name');
            $t->string('client_phone');
            $t->string('client_email')->nullable();
            $t->foreignId('property_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $t->decimal('budget_min', 14, 2)->nullable();
            $t->decimal('budget_max', 14, 2)->nullable();
            $t->enum('source', ['facebook','google','website','referral','walk_in','other'])->default('other');
            $t->enum('status', ['new','contacted','site_visit','negotiation','booked','closed_won','closed_lost'])->default('new')->index();
            $t->text('requirements')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('leads'); }
};
