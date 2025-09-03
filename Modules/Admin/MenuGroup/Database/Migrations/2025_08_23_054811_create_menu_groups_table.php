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
        Schema::create('menu_groups', function (Blueprint $table) {
            $table->id();
            $table->micro(withSlug:false);
            $table->string('name')->unique();
        });
        Schema::table('menus', function (Blueprint $table) {
            $table->foreignId('menu_group_id')->nullable();
            $table->foreign('menu_group_id','foreign_key_menu_groups_table_menus')->references('id')->on('menus')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropForeign('foreign_key_menu_groups_table_menus');
            $table->dropColumn('menu_group_id');
        });
        Schema::dropIfExists('menu_groups');
    }
};
