<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('locale_id')->constrained()->onDelete('cascade');
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            $table->string('key')->index();
            $table->text('content');
            $table->timestamps();

            $table->unique(['locale_id', 'tag_id', 'key']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('translations');
    }
};
