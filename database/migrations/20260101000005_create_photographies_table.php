<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('photographies', function (Blueprint $table) {
            $table->id();
$table->string('name');
$table->string('image')->nullable();
$table->string('phone');
$table->string('address');
$table->text('details');
$table->string('type_of_photography');
$table->decimal('price', 10, 2);
$table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('photographies');
    }
};
