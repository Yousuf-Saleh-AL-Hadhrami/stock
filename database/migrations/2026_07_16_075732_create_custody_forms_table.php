<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custody_forms', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | بيانات النموذج والمرجع
            |--------------------------------------------------------------------------
            */

            $table->string('form_title')->default('استمارة عهدة جهاز دائم / مؤقت للموظفين وأقسام المديرية');

            $table->string('form_code', 100)->nullable(); 
            // مثال: ن إ ج

            $table->string('form_version', 50)->default('00');

            $table->string('page_number', 50)->nullable();

            $table->string('correspondence_no', 100)->nullable();
            // رقم المراسلة

            $table->date('form_date')->nullable();
            // التاريخ الظاهر في النموذج

            /*
            |--------------------------------------------------------------------------
            | مصدر العهدة
            |--------------------------------------------------------------------------
            | direct         = عهدة مباشرة
            | employee_order = من طلب موظف
            | school_order   = من طلب مدرسة
            |--------------------------------------------------------------------------
            */

            $table->enum('source_type', [
                'direct',
                'employee_order',
                'school_order',
            ])->default('direct');

            $table->unsignedBigInteger('source_id')->nullable();

            /*
            |--------------------------------------------------------------------------
            | نوع المستفيد
            |--------------------------------------------------------------------------
            | employee   = موظف
            | school     = مدرسة
            | department = قسم / دائرة
            |--------------------------------------------------------------------------
            */

            $table->enum('beneficiary_type', [
                'employee',
                'school',
                'department',
            ]);

            /*
            |--------------------------------------------------------------------------
            | بيانات الموظف
            |--------------------------------------------------------------------------
            */

            $table->string('employee_name')->nullable();

            $table->string('job_title')->nullable();

            $table->string('job_number', 100)->nullable();

            $table->string('civil_number', 100)->nullable();

            /*
            |--------------------------------------------------------------------------
            | بيانات المدرسة
            |--------------------------------------------------------------------------
            | school_id يشير إلى applicants.id من قاعدة expenses
            | بدون foreign key لأن الجدول في قاعدة بيانات أخرى
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('school_id')->nullable();

            /*
            |--------------------------------------------------------------------------
            | الدائرة والقسم
            |--------------------------------------------------------------------------
            */

            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('section_id')
                ->nullable()
                ->constrained('sections')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            /*
            |--------------------------------------------------------------------------
            | الجهاز المطلوب حسب طلب الجهة الطالبة
            |--------------------------------------------------------------------------
            */

            $table->foreignId('requested_device_type_id')
                ->nullable()
                ->constrained('device_types')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->enum('requested_computer_type', [
                'desktop',
                'laptop',
            ])->nullable();

            $table->text('requested_accessories')->nullable();

            $table->text('requested_spare_parts')->nullable();

            /*
            |--------------------------------------------------------------------------
            | بيانات الجهاز المصروف فعلياً
            |--------------------------------------------------------------------------
            */

            $table->foreignId('device_type_id')
                ->constrained('device_types')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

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

            $table->enum('issued_computer_type', [
                'desktop',
                'laptop',
            ])->nullable();

            $table->text('issued_accessories')->nullable();

            $table->text('issued_spare_parts')->nullable();

            $table->string('serial_number')->nullable();

            $table->string('asset_code')->nullable();

            $table->string('device_location_number')->nullable();

            $table->enum('device_condition', [
                'new',
                'used',
            ])->default('new');

            /*
            |--------------------------------------------------------------------------
            | بيانات الجهاز القديم إن وجد
            |--------------------------------------------------------------------------
            */

            $table->boolean('old_device_delivered')->default(false);

            $table->string('old_device_brand')->nullable();

            $table->string('old_device_model')->nullable();

            $table->string('old_serial_number')->nullable();

            $table->string('old_asset_code')->nullable();

            $table->text('old_device_notes')->nullable();

            /*
            |--------------------------------------------------------------------------
            | سبب أو حالة الطلب
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_new_appointment')->default(false);
            // تعيين جديد بالمديرية

            $table->boolean('has_no_previous_device')->default(false);
            // لا يوجد لديه جهاز مسبقاً

            $table->boolean('added_to_waiting_list')->default(false);
            // يضاف إلى قائمة الطلبات

            /*
            |--------------------------------------------------------------------------
            | بيانات العهدة
            |--------------------------------------------------------------------------
            */

            $table->enum('custody_type', [
                'permanent',
                'temporary',
            ])->default('permanent');

            $table->timestamp('issued_date');
            // تاريخ صرف الجهاز

            $table->date('received_date')->nullable();
            // تاريخ استلام الموظف للجهاز

            $table->date('temporary_until')->nullable();
            // الفترة في حالة الجهاز المؤقت

            /*
            |--------------------------------------------------------------------------
            | حالة العهدة
            |--------------------------------------------------------------------------
            | active   = العهدة قائمة
            | returned = تم إرجاع الجهاز
            | cancelled = ملغاة
            |--------------------------------------------------------------------------
            */

            $table->enum('custody_status', [
                'active',
                'returned',
                'cancelled',
            ])->default('active');

            $table->timestamp('returned_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | التسليم والاستلام
            |--------------------------------------------------------------------------
            */

            $table->foreignId('delivered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('delivered_by_name')->nullable();

            $table->string('received_by')->nullable();

            /*
            |--------------------------------------------------------------------------
            | التوقيعات الإلكترونية
            |--------------------------------------------------------------------------
            | يتم تخزين التوقيع Base64 في قاعدة البيانات
            |--------------------------------------------------------------------------
            */

            $table->longText('recipient_signature')->nullable();
            // توقيع الموظف عند استلام الجهاز

            $table->timestamp('receiver_signed_at')->nullable();

            $table->longText('delivered_by_signature')->nullable();
            // توقيع من قام بتسليم الجهاز

            $table->timestamp('delivered_by_signed_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | التعهدات
            |--------------------------------------------------------------------------
            */

            $table->boolean('acknowledged_data_is_correct')->default(false);

            $table->boolean('acknowledged_transfer_or_resignation_return')->default(false);

            $table->boolean('acknowledged_temporary_return')->default(false);

            /*
            |--------------------------------------------------------------------------
            | ملاحظات عامة
            |--------------------------------------------------------------------------
            */

            $table->text('notes')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index(['source_type', 'source_id']);

            $table->index('beneficiary_type');

            $table->index('school_id');

            $table->index('department_id');

            $table->index('section_id');

            $table->index('device_type_id');

            $table->index('device_brand_id');

            $table->index('device_model_id');

            $table->index('requested_device_type_id');

            $table->index('serial_number');

            $table->index('asset_code');

            $table->index('old_serial_number');

            $table->index('old_asset_code');

            $table->index('custody_type');

            $table->index('custody_status');

            $table->index('issued_date');

            $table->index('received_date');

            $table->index('correspondence_no');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custody_forms');
    }
};