<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['pending_review', 'quotation_ready', 'approved', 'rejected'])->default('pending_review');
            $table->decimal('setup_molding_fee', 12, 2)->nullable();
            $table->decimal('total_components_price', 12, 2)->nullable();
            $table->decimal('shipping_fee', 12, 2)->nullable();
            $table->decimal('grand_total_price', 12, 2)->nullable();
            $table->string('quotation_pdf_path')->nullable();
            $table->date('desired_delivery_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfqs');
    }
};
