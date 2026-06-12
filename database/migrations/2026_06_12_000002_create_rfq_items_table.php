<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfq_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rfq_id')->constrained()->onDelete('cascade');
            $table->string('component_name');
            $table->string('manufacturing_process');
            $table->string('material_type');
            $table->integer('dimension_length'); // mm
            $table->integer('dimension_width'); // mm
            $table->integer('dimension_height'); // mm
            $table->string('tolerance_level');
            $table->integer('quantity');
            $table->string('design_file_path');
            $table->decimal('price_per_pcs', 12, 2)->nullable();
            $table->text('additional_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfq_items');
    }
};
