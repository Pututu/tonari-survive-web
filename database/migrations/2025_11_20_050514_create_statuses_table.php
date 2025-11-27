<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // ဘယ်သူတင်တာလဲ
            $table->string('body'); // Status စာသား (ဥပမာ - "Help needed!") 
            $table->string('type'); // status like green or red
            $table->string('image')->nullable(); // for image
            $table->decimal('latitude', 10, 8)->nullable(); // တည်နေရာ (Lat)
            $table->decimal('longitude', 11, 8)->nullable(); // တည်နေရာ (Long)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('statuses');
    }
};
