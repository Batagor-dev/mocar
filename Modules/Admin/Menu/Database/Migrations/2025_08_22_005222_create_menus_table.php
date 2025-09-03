<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->micro(withSlug:false);
            $table->foreignId('permission_group_id')->nullable();
            $table->foreign('permission_group_id','foreign_key_permission_groups_table_menus')->references('id')->on('permission_groups')->onDelete('cascade');
            $table->string('nama');
            $table->string('icon')->nullable();
            $table->string('route')->nullable()->unique();
            $table->enum('status',['Active','Non Active']);
            $table->tinyInteger('sort');
        });
        Schema::table('menus', function (Blueprint $table) {
            $table->foreignId('menu_id')->nullable();
            $table->foreign('menu_id','foreign_key_menus_table_menus')->references('id')->on('menus')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropForeign('foreign_key_permission_groups_table_menus');
            $table->dropForeign('foreign_key_menus_table_menus');
            $table->dropColumn('permission_group_id');
            $table->dropColumn('menu_id');
        });
        Schema::dropIfExists('menus');
    }
};
