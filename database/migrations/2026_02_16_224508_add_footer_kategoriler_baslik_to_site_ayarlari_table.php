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
        Schema::table('site_ayarlari', function (Blueprint $table) {
            $table->string('footer_kategoriler_baslik', 100)->nullable()->after('footer_kisa_metin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_ayarlari', function (Blueprint $table) {
            $table->dropColumn('footer_kategoriler_baslik');
        });
    }
};
