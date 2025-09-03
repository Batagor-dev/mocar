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
        Schema::create('permission_groups', function (Blueprint $table) {
            $table->id();
            $table->micro(withSlug:false);
            $table->string('name')->unique();
        });
        Schema::table('permission_groups', function (Blueprint $table) {
            $table->foreignId('permission_group_id')->nullable();
            $table->foreign('permission_group_id','foreign_key_permission_groups_table_permission_groups')->references('id')->on('permission_groups')->onDelete('cascade');
        });
        Schema::table('permissions', function (Blueprint $table) {
            $table->foreignId('permission_group_id');
            $table->foreign('permission_group_id','foreign_key_permission_groups_table_permissions')->references('id')->on('permission_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropForeign('foreign_key_permission_groups_table_permissions');
            $table->dropColumn('permission_group_id');
        });
        Schema::table('permission_groups', function (Blueprint $table) {
            $table->dropForeign('foreign_key_permission_groups_table_permission_groups');
            $table->dropColumn('permission_group_id');
        });
        Schema::dropIfExists('permission_groups');
    }
};
