<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('halls', function (Blueprint $table) {
            $table->id();
$table->string('name');
$table->string('image')->nullable();
$table->string('phone');
$table->string('address');
$table->text('details');
$table->decimal('price', 10, 2);
$table->integer('guest_count')->nullable();
$table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('halls');
    }
};
