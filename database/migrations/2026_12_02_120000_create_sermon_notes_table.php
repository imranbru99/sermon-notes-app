<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sermon_notes', function (Blueprint $table) {
            $table->id();
            $table->string('sermon_title');
            $table->date('preached_on')->nullable();
            $table->string('scripture');
            $table->string('series_name');
            $table->boolean('landed')->default(false);
            $table->string('voice');
            $table->text('outline')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sermon_notes');
    }
};
