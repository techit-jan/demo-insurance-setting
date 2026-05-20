<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discount_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insurance_company_id')->constrained('insurance_companies')->cascadeOnDelete();
            $table->enum('insurance_class', ['VMI1', 'VMI2', 'VMI2+', 'VMI3', 'VMI3+']);
            $table->enum('repair_type', ['company', 'dealer']);
            $table->foreignId('car_model_id')->constrained('car_models')->cascadeOnDelete();
            $table->tinyInteger('is_existing_customer');
            $table->decimal('discount_percentage', 5, 2)->default(0.00);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();

            $table->unique(
                ['insurance_company_id', 'insurance_class', 'repair_type', 'car_model_id', 'is_existing_customer'],
                'discount_rules_scope_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_rules');
    }
};
