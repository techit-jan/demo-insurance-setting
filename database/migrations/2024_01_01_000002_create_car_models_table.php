<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insurance_company_id')->constrained('insurance_companies')->cascadeOnDelete();
            $table->enum('insurance_class', ['VMI1', 'VMI2', 'VMI2+', 'VMI3', 'VMI3+']);
            $table->enum('repair_type', ['company', 'dealer']);
            $table->string('model_name', 200);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();

            $table->unique(
                ['insurance_company_id', 'insurance_class', 'repair_type', 'model_name'],
                'car_models_scope_unique'
            );
            $table->index(
                ['insurance_company_id', 'insurance_class', 'repair_type'],
                'car_models_scope_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_models');
    }
};
