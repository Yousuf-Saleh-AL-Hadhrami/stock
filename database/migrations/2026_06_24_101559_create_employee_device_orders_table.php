<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_device_orders', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | بيانات الموظف
            |--------------------------------------------------------------------------
            */
            $table->string('employee_name');
            $table->string('job_number', 100);

            $table->foreignId('department_id')
                ->constrained('departments')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('section_id')
                ->constrained('sections')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            /*
            |--------------------------------------------------------------------------
            | بيانات الجهاز والطلب
            |--------------------------------------------------------------------------
            */
            $table->foreignId('device_type_id')
                ->constrained('device_types')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->enum('employee_status', ['new', 'registered', 'seconded'])
                ->default('new');

            $table->enum('request_type', ['new', 'replace']);

            $table->string('correspondence_no', 100)
                ->nullable()
                ->unique();

            $table->date('order_date');

            /*
            |--------------------------------------------------------------------------
            | حالة استلام الطلب
            |--------------------------------------------------------------------------
            */
            $table->enum('received_status', ['not received', 'received'])
                ->default('not received');

            $table->date('date_received')->nullable();

            $table->text('notes')->nullable();

            $table->timestamp('created_at')->useCurrent();

            /*
            |--------------------------------------------------------------------------
            | فهارس لتحسين البحث
            |--------------------------------------------------------------------------
            */
            $table->index('employee_name');
            $table->index('job_number');
            $table->index('request_type');
            $table->index('received_status');
            $table->index('order_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_device_orders');
    }
};