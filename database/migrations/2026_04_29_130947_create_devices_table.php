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
        Schema::create('devices', function (Blueprint $table) {
            $table->id(); // id first ✅

            // ربط الجهاز بالموديل (ومن خلاله نعرف النوع والطراز)
            $table->foreignId('device_model_id')
                  ->constrained('device_models')
                  ->cascadeOnDelete();

            // الرقم التسلسلي (اختياري لبعض الأجهزة)
            $table->string('serial_number')->nullable()->unique();

            // حالة الجهاز
            $table->enum('status', ['active', 'damaged', 'in_repair', 'lost'])
                  ->default('active');

            // ملاحظات
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};