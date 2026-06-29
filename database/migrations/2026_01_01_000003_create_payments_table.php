<?php

use App\Enums\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table): void {
            $table->id();
            $table->uuid('payment_id')->unique();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->string('status')->default(PaymentStatus::Pending->value)->index();
            $table->string('method')->index();
            $table->decimal('amount', 12, 2);
            $table->json('gateway_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
