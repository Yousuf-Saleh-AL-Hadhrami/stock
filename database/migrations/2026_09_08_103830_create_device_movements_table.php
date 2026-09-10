<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_movements', function (Blueprint $table) {

            $table->id();

            // الجهاز الذي تحرك
            $table->foreignId('device_id')
                ->constrained('devices')
                ->cascadeOnDelete();

            // نوع الحركة
            $table->enum('movement_type', [
                'store_in',     // إدخال للمخزن
                'store_out',    // إخراج من المخزن
                'install',      // تركيب على جهاز
                'remove',       // فك من جهاز
                'transfer',     // نقل من مخزن إلى مخزن
            ]);

            // المخزن السابق
            $table->foreignId('from_warehouse_id')
                ->nullable()
                ->constrained('warehouses')
                ->nullOnDelete();

            // المخزن الجديد
            $table->foreignId('to_warehouse_id')
                ->nullable()
                ->constrained('warehouses')
                ->nullOnDelete();

            // Serial الجهاز الذي تم تركيب هذا الجهاز عليه
            $table->string('host_serial_number')->nullable();

            // الموظف المستفيد - إذا كان عندك جدول employees لاحقًا
            $table->unsignedBigInteger('employee_id')->nullable();

            // ملاحظات الحركة
            $table->text('notes')->nullable();

            // تاريخ الحركة
            $table->timestamp('moved_at')->useCurrent();

            $table->timestamps();

            $table->index('device_id');
            $table->index('movement_type');
            $table->index('host_serial_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_movements');
    }
};
