<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('option_type')->index();
            $table->string('option_name');
            $table->decimal('additional_price', 12, 2)->default(0.00);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['service_id', 'option_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_options');
    }
};

