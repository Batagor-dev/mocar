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
        Schema::create('article_categories', function (Blueprint $table) {
            $table->id();
            $table->micro(withSlug:true);
            $table->string('title');
            $table->text('description')->nullable();
        });

        // Cek DB driver
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            // PostgreSQL: partial unique index (hanya untuk deleted_at IS NULL)
            DB::statement('
                CREATE UNIQUE INDEX article_categories_title_unique
                ON article_categories (title)
                WHERE deleted_at IS NULL
            ');
        } else {
            // MySQL/MariaDB: unique biasa + deleted_at
            Schema::table('article_categories', function (Blueprint $table) {
                $table->unique(['title'], 'article_categories_unique_idx');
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
            DB::statement('DROP INDEX IF EXISTS article_categories_title_unique');
        } else {
            Schema::table('article_categories', function (Blueprint $table) {
                $table->dropUnique('article_categories_unique_idx');
            });
        }

        Schema::dropIfExists('article_categories');
    }
};
