<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->micro(withSlug:true);
            $table->string('title');
            $table->foreignId('user_id');
            $table->date('published_at')->nullable();
            $table->string('summary',160);
            $table->longText('content');
            $table->json('thumbnail')->nullable();
            $table->enum('status', ['Draft', 'Published', 'Archived'])->default('Draft');
            $table->foreign('user_id','foreign_user_table_article')->references('id')->on('users')->onDelete('cascade');
        });

        // Cek DB driver
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            // PostgreSQL: partial unique index (hanya untuk deleted_at IS NULL)
            DB::statement('
                CREATE UNIQUE INDEX articles_title_unique
                ON articles (title)
                WHERE deleted_at IS NULL
            ');
        } else {
            // MySQL/MariaDB: unique biasa + deleted_at
            Schema::table('articles', function (Blueprint $table) {
                $table->unique(['title'], 'articles_unique_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS articles_title_unique');
        } else {
            Schema::table('articles', function (Blueprint $table) {
                $table->dropUnique('articles_unique_idx');
            });
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign('foreign_user_table_article');
        });
        Schema::dropIfExists('articles');
    }
};
