<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->string('nisn', 10);
            $table->foreign('nisn')->references('nisn')->on('students')->onDelete('cascade');
            $table->date('payment_date');
            $table->string('month_paid', 20);
            $table->string('year_paid', 4);
            $table->foreignId('spp_id')->constrained('spps')->onDelete('cascade');
            $table->integer('amount_paid');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
