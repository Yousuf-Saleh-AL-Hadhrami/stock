<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_return_items', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | استمارة الإرجاع
            |--------------------------------------------------------------------------
            */

            $table->foreignId('device_return_form_id')
                ->constrained('device_return_forms')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();


            /*
            |--------------------------------------------------------------------------
            | بيانات الجهاز
            |--------------------------------------------------------------------------
            */

            $table->foreignId('device_type_id')
                ->nullable()
                ->constrained('device_types')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->string('device_type_other_label')
                ->nullable();


            $table->foreignId('device_brand_id')
                ->nullable()
                ->constrained('device_brands')
                ->nullOnDelete()
                ->cascadeOnUpdate();


            $table->foreignId('device_model_id')
                ->nullable()
                ->constrained('device_models')
                ->nullOnDelete()
                ->cascadeOnUpdate();


            /*
            |--------------------------------------------------------------------------
            | أرقام الجهاز
            |--------------------------------------------------------------------------
            */

            $table->string('serial_number')
                ->nullable();

            $table->string('asset_code')
                ->nullable();

            $table->string('device_location_number')
                ->nullable();


            /*
            |--------------------------------------------------------------------------
            | ملاحظات
            |--------------------------------------------------------------------------
            */

            $table->text('notes')
                ->nullable();


            $table->timestamps();


            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index('device_return_form_id');
            $table->index('device_type_id');
            $table->index('device_brand_id');
            $table->index('device_model_id');
            $table->index('serial_number');
            $table->index('asset_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_return_items');
    }
};
