<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerVisitsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customer_visits', function (Blueprint $table) {
            $table->id();

            // مطابق لعمود id في جدول customer (bigint unsigned)
            $table->unsignedBigInteger('customer_id');

            // 👤 اسم العميل وقت تسجيل الزيارة
            $table->string('customer_name', 190);

            // 🗓️ ميعاد الزيارة (تاريخ + وقت)
            $table->dateTime('visit_at')->nullable();

            // 📝 وصف الزيارة
            $table->text('description')->nullable();

            $table->timestamps();

            // FK على جدول customer
            $table->foreign('customer_id')
                  ->references('id')->on('customer')
                  ->onDelete('cascade');

            $table->index(['customer_id', 'visit_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_visits');
    }
}
