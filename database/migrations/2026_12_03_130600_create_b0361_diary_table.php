<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0361_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->date('follow_up_on')->nullable();
            $table->string('severity');
            $table->string('witness_name');
            $table->boolean('public_flag')->default(false);
            $table->text('diary_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0361_diary');
    }
};
