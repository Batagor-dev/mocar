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
        Schema::create('provinsis', function (Blueprint $table) {
            $table->id();
            $table->micro(withSlug:false);
            $table->char('code',2);
            $table->string('name');
        });
        Schema::table('profiles', function (Blueprint $table) {
            $table->foreignId('provinsi_id')->nullable()->after('photo');
            $table->foreign('provinsi_id','foreign_key_provinsis_table_profiles')->references('id')->on('provinsis')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropForeign('foreign_key_provinsis_table_profiles');
            $table->dropColumn('provinsi_id');
        });
        Schema::dropIfExists('provinsis');
    }
};
