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
        Schema::create('kotas', function (Blueprint $table) {
            $table->id();
            $table->micro(withSlug:false);
            $table->foreignId('provinsi_id');
            $table->foreign('provinsi_id','foreign_key_provinsi_table_kotas')->references('id')->on('provinsis')->onDelete('cascade');
            $table->char('code',5);
            $table->string('name');
        });
        Schema::table('profiles', function (Blueprint $table) {
            $table->foreignId('kota_id')->nullable()->after('provinsi_id');
            $table->foreign('kota_id','foreign_key_kotas_table_profiles')->references('id')->on('kotas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropForeign('foreign_key_kotas_table_profiles');
            $table->dropColumn('kota_id');
        });
        Schema::table('kotas', function (Blueprint $table) {
            $table->dropForeign('foreign_key_provinsi_table_kotas');
            $table->dropColumn('provinsi_id');
        });
        Schema::dropIfExists('kotas');
    }
};
