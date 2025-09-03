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
        Schema::create('kecamatans', function (Blueprint $table) {
            $table->id();
            $table->micro(withSlug:false);
            $table->foreignId('kota_id');
            $table->foreign('kota_id','foreign_key_kota_table_kecamatans')->references('id')->on('kotas')->onDelete('cascade');
            $table->char('code',8);
            $table->string('name');
        });
        Schema::table('profiles', function (Blueprint $table) {
            $table->foreignId('kecamatan_id')->nullable()->after('kota_id');
            $table->foreign('kecamatan_id','foreign_key_kecamatans_table_profiles')->references('id')->on('kecamatans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropForeign('foreign_key_kecamatans_table_profiles');
            $table->dropColumn('kecamatan_id');
        });
        Schema::table('kecamatans', function (Blueprint $table) {
            $table->dropForeign('foreign_key_kota_table_kecamatans');
            $table->dropColumn('kota_id');
        });
        Schema::dropIfExists('kecamatans');
    }
};
