<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLanguagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('locale')->nullable();
            $table->string('native')->nullable();
            $table->tinyInteger('active')->nullable()->default(1);
            $table->timestamps();
        });
        Schema::create('language_translations', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('language_id')->unsigned()->nullable();
            $table->string('locale')->index();
            $table->string('title')->nullable();
            $table->unique(['language_id', 'locale']);
            $table->foreign('language_id')->references('id')->on('languages')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('languages');
    }
}
