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
        Schema::create('kelurahans', function (Blueprint $table) {
            $table->id();
            $table->micro(withSlug:false);
            $table->foreignId('kecamatan_id');
            $table->foreign('kecamatan_id','foreign_key_kecamatan_table_kelurahans')->references('id')->on('kecamatans')->onDelete('cascade');
            $table->char('code',13);
            $table->string('name');
        });
        Schema::table('profiles', function (Blueprint $table) {
            $table->foreignId('kelurahan_id')->nullable()->after('kecamatan_id');
            $table->foreign('kelurahan_id','foreign_key_kelurahans_table_profiles')->references('id')->on('kelurahans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropForeign('foreign_key_kelurahans_table_profiles');
            $table->dropColumn('kelurahan_id');
        });
        Schema::table('kelurahans', function (Blueprint $table) {
            $table->dropForeign('foreign_key_kecamatan_table_kelurahans');
            $table->dropColumn('kecamatan_id');
        });
        Schema::dropIfExists('kelurahans');
    }
};
