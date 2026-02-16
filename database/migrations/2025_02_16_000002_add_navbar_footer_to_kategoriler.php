<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategoriler', function (Blueprint $table) {
            $table->boolean('navbar_goster')->default(true)->after('anasayfa_sira');
            $table->boolean('footer_goster')->default(true)->after('navbar_goster');
        });
    }

    public function down(): void
    {
        Schema::table('kategoriler', function (Blueprint $table) {
            $table->dropColumn(['navbar_goster', 'footer_goster']);
        });
    }
};
