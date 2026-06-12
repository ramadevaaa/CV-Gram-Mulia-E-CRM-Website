<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_tenders', function (Blueprint $table) {
            $table->id();
            $table->string('material_name');
            $table->integer('required_quantity');
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->date('due_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_tenders');
    }
};
