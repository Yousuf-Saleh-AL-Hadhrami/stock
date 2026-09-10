<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_device_orders', function (Blueprint $table) {
            $table->id();

            // العلاقات (Modern Laravel way)
            $table->foreignId('school_id');

            $table->foreignId('device_type_id')
                ->constrained('device_types')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->enum('request_type', ['new', 'replace']);

            $table->foreignId('facility_id')
                ->constrained('facilities')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('correspondence_no', 100)->nullable()->unique();

            $table->date('order_date');

            $table->enum('received_status', ['not received', 'received'])
                ->default('not received');

            $table->date('date_received')->nullable();

            $table->text('notes')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_device_orders');
    }
};