<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iptal_iade_talepleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siparis_id')->constrained('siparisler')->cascadeOnDelete();
            $table->foreignId('siparis_item_id')->constrained('siparis_itemleri')->cascadeOnDelete();
            $table->foreignId('musteri_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('satici_id')->constrained('users')->cascadeOnDelete();
            $table->string('tur', 10); // IPTAL, IADE
            $table->string('sebepler')->nullable(); // virgülle ayrılmış checkbox değerleri
            $table->text('aciklama')->nullable();
            $table->string('durum', 20)->default('BEKLIYOR'); // BEKLIYOR, INCELENIYOR, ONAYLANDI, REDDEDILDI
            $table->text('satici_not')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iptal_iade_talepleri');
    }
};
