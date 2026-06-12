<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rfq_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('po_internal_number')->nullable();
            $table->string('po_document_path')->nullable();
            $table->enum('payment_status', ['unpaid', 'down_payment', 'paid_off'])->default('unpaid');
            $table->string('payment_proof_path')->nullable();
            $table->string('term_of_payment')->nullable();
            $table->enum('production_status', ['validated', 'molding', 'mass_production', 'quality_control', 'shipped', 'completed'])->default('validated');
            $table->string('shipping_tracking_number')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
