<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('collect_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_category_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('fee_subcategory_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('section_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('classes_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('fee_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('amount');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collect_fees');
    }
};
