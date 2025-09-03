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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->micro(withSlug:false);
            $table->foreignId('user_id');
            $table->foreign('user_id','foreign_key_users_table_profiles')->references('id')->on('users')->onDelete('cascade');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone')->nullable();
            $table->date('dob')->nullable();
            $table->string('pob')->nullable();
            $table->enum('gender',['Laki-Laki','Perempuan','Tidak Disebutkan'])->nullable();
            $table->string('photo')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kodepos')->nullable();
            $table->text('bio')->nullable();
            $table->json('social_media')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropForeign('foreign_key_users_table_profiles');
            $table->dropColumn('user_id');
        });
        Schema::dropIfExists('profiles');
    }
};
