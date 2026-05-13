<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->string('reference', 64)->unique();
            $t->string('payer_name');
            $t->decimal('amount', 14, 2);
            $t->string('currency', 3)->default('USD');
            $t->enum('status', ['pending', 'paid', 'failed', 'refunded'])->default('pending')->index();
            $t->string('method', 64)->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->text('notes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
