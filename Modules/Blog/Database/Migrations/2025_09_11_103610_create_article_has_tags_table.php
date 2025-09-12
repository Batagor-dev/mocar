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
        Schema::create('article_has_tags', function (Blueprint $table) {
            $table->foreignId('article_id');
            $table->foreignId('article_tag_id');
            $table->primary(['article_id','article_tag_id']);

            $table->foreign('article_id','foreign_article_and_tag')->references('id')->on('articles')->onDelete('cascade');
            $table->foreign('article_tag_id','foreign_tag_and_article')->references('id')->on('article_tags')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('article_has_tags', function (Blueprint $table) {
            $table->dropForeign('foreign_article_and_tag');
            $table->dropForeign('foreign_tag_and_article');
        });
        Schema::dropIfExists('article_has_tags');
    }
};
