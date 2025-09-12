<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('article_has_categories', function (Blueprint $table) {
            $table->foreignId('article_id');
            $table->foreignId('article_category_id');
            $table->primary(['article_id','article_category_id']);

            $table->foreign('article_id','foreign_article_and_article_category')->references('id')->on('articles')->onDelete('cascade');
            $table->foreign('article_category_id','foreign_article_category_and_article')->references('id')->on('article_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('article_has_categories', function (Blueprint $table) {
            $table->dropForeign('foreign_article_and_article_category');
            $table->dropForeign('foreign_article_category_and_article');
        });
        Schema::dropIfExists('article_has_categories');
    }
};
