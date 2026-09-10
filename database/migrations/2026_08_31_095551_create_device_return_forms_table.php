<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_return_forms', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | ربط اختياري بالعهدة الأصلية
            |--------------------------------------------------------------------------
            | إذا تم اختيار عهدة موجودة من custody_forms يتم تعبئة البيانات تلقائياً
            | ويتم تحديث حالة العهدة الأصلية عند حفظ الإرجاع (custody_status = returned)
            |--------------------------------------------------------------------------
            */

            $table->foreignId('custody_form_id')
                ->nullable()
                ->constrained('custody_forms')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->string('correspondence_no', 100)->nullable();
            // رقم المراسلة (ترسل نسخة بنظام المراسلات)

            $table->date('form_date')->nullable();

            /*
            |--------------------------------------------------------------------------
            | بيانات الموظف المُرجع للجهاز
            |--------------------------------------------------------------------------
            */

            $table->string('employee_name');

            $table->string('job_number', 100)->nullable();

            $table->string('civil_number', 100)->nullable();

            $table->string('job_title')->nullable();

            /*
            |--------------------------------------------------------------------------
            | الجهة المستلمة للجهاز (استلم قسم / مدرسة)
            |--------------------------------------------------------------------------
            | school     = مدرسة
            | department = قسم الدعم الفني / دائرة تقنية المعلومات
            |--------------------------------------------------------------------------
            */

            $table->enum('receiving_entity_type', [
                'school',
                'department',
            ]);

            $table->unsignedBigInteger('school_id')->nullable();
            // يشير إلى applicants.id في قاعدة بيانات expenses (بدون foreign key)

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
            | سبب الإرجاع
            |--------------------------------------------------------------------------
            */

            $table->enum('return_reason', [
                'resignation',              // استقالة
                'end_of_service',           // انتهاء خدمة
                'transfer',                 // نقل
                'study_or_long_leave',      // إجازة دراسية / اعتيادية طويلة
                'other',                    // أخرى
            ]);

            $table->text('return_reason_other')->nullable();

            /*
            |--------------------------------------------------------------------------
            | إقرار الموظف
            |--------------------------------------------------------------------------
            */

            $table->boolean('employee_acknowledged_files_transferred')->default(false);
            // أقر بأنه قام بنقل كافة ملفاته وليس له علاقة بالجهاز بعد تسليمه

            /*
            |--------------------------------------------------------------------------
            | توقيع الموظف المُرجع للجهاز
            |--------------------------------------------------------------------------
            */

            $table->longText('employee_signature')->nullable();
            // بعد الحفظ يتم استبدال Base64 بمسار الملف المخزّن

            $table->timestamp('employee_signed_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | بيانات مستلم الجهاز (المستخدم المسجل دخوله حالياً)
            |--------------------------------------------------------------------------
            | لا يوجد حقل اسم منفصل، الاسم يُجلب عبر العلاقة مع جدول users
            |--------------------------------------------------------------------------
            */

            $table->foreignId('received_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->longText('received_by_signature')->nullable();

            $table->timestamp('received_by_signed_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | الاعتماد (يعتمد،، مدير المدرسة / قسم الدعم الفني)
            |--------------------------------------------------------------------------
            */

            $table->string('approved_by_name')->nullable();

            $table->timestamp('approved_at')->nullable();

            /*
            |--------------------------------------------------------------------------
            | حالة الاستمارة
            |--------------------------------------------------------------------------
            */

            $table->enum('status', [
                'draft',
                'completed',
            ])->default('completed');

            $table->text('notes')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index('custody_form_id');
            $table->index('employee_name');
            $table->index('job_number');
            $table->index('civil_number');
            $table->index('receiving_entity_type');
            $table->index('school_id');
            $table->index('department_id');
            $table->index('section_id');
            $table->index('return_reason');
            $table->index('form_date');
            $table->index('correspondence_no');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_return_forms');
    }
};