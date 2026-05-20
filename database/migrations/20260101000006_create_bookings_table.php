<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
$table->string('service_type');
$table->unsignedBigInteger('service_id');
$table->string('customer_name');
$table->string('phone');
$table->string('email');
$table->date('booking_date');
$table->string('occasion_type');
$table->enum('gender', ['male', 'female', 'mixed'])->default('mixed');
$table->text('notes')->nullable();
$table->enum('status', ['pending', 'confirmed', 'rejected'])->default('pending');
$table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
