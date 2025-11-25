<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupplierPaymentPlansTable extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_payment_plans', function (Blueprint $table) {
            $table->id();

            // 🔗 المورد و الفاتورة
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('purchase_id');

            // رقم القسط
            $table->unsignedSmallInteger('installment_no')->default(1);

            // تاريخ الاستحقاق
            $table->date('due_date');

            // المبلغ
            $table->decimal('amount', 24, 4);

            // حالة القسط
            $table->enum('status', ['pending', 'paid', 'overdue', 'cancelled'])
                  ->default('pending');

            // تاريخ السداد الفعلي (إن وُجد)
            $table->date('paid_at')->nullable();

            // ملاحظات
            $table->text('notes')->nullable();

            $table->timestamps();

            // علاقات
            $table->foreign('supplier_id')
                  ->references('id')->on('suppliers')
                  ->onDelete('cascade');

            $table->foreign('purchase_id')
                  ->references('id')->on('purchases')
                  ->onDelete('cascade');

            $table->index(['supplier_id', 'purchase_id']);
            $table->index(['due_date', 'paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_payment_plans');
    }
}
