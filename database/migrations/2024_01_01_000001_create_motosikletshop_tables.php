<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_ayarlari', function (Blueprint $table) {
            $table->id();
            $table->string('site_adi', 100)->default('Çelik Motor Aksesuar');
            $table->text('footer_kisa_metin')->nullable();
            $table->string('telefon', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('adres')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('copyright_metin', 200)->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('promo_metin', 200)->nullable();
            $table->string('arama_placeholder', 100)->nullable();
            $table->string('varsayilan_meta_aciklama')->nullable();
            $table->string('varsayilan_sayfa_baslik', 120)->nullable();
            $table->string('chatbot_baslik', 80)->nullable();
            $table->text('chatbot_ilk_mesaj')->nullable();
            $table->string('chatbot_placeholder', 80)->nullable();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('is_staff')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('kategoriler', function (Blueprint $table) {
            $table->id();
            $table->string('ad', 100)->unique();
            $table->string('resim')->nullable();
            $table->text('aciklama')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->foreignId('ust_kategori_id')->nullable()->constrained('kategoriler')->nullOnDelete();
            $table->boolean('aktif')->default(true);
            $table->boolean('anasayfada_goster')->default(false);
            $table->unsignedInteger('anasayfa_sira')->default(0);
            $table->timestamps();
        });

        Schema::create('alt_kategoriler', function (Blueprint $table) {
            $table->id();
            $table->string('ad', 100);
            $table->foreignId('kategori_id')->constrained('kategoriler')->cascadeOnDelete();
            $table->text('aciklama')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('markalar', function (Blueprint $table) {
            $table->id();
            $table->string('ad', 100)->unique();
            $table->string('logo')->nullable();
            $table->text('aciklama')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('urunler', function (Blueprint $table) {
            $table->id();
            $table->string('ad', 200);
            $table->text('aciklama');
            $table->string('kisa_aciklama', 300)->nullable();
            $table->foreignId('kategori_id')->constrained('kategoriler')->cascadeOnDelete();
            $table->foreignId('alt_kategori_id')->nullable()->constrained('alt_kategoriler')->nullOnDelete();
            $table->foreignId('marka_id')->nullable()->constrained('markalar')->nullOnDelete();
            $table->foreignId('satici_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('fiyat', 10, 2);
            $table->decimal('eski_fiyat', 10, 2)->nullable();
            $table->unsignedInteger('stok_adedi')->default(0);
            $table->boolean('aktif')->default(true);
            $table->boolean('onerilen')->default(false);
            $table->boolean('yeni_urun')->default(false);
            $table->boolean('indirimli')->default(false);
            $table->string('slug')->unique()->nullable();
            $table->string('resim')->nullable();
            $table->string('kime_gore', 10)->nullable();
            $table->timestamps();
        });

        Schema::create('urun_bedenleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->string('beden', 10);
            $table->unsignedInteger('stok_adedi')->default(0);
            $table->unique(['urun_id', 'beden']);
        });

        Schema::create('urun_resimleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->string('resim');
            $table->unsignedInteger('sira')->default(0);
            $table->string('aciklama', 200)->nullable();
        });

        Schema::create('yorumlar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->string('isim', 100);
            $table->string('email')->nullable();
            $table->string('baslik', 200);
            $table->text('icerik');
            $table->unsignedTinyInteger('puan');
            $table->boolean('onaylandi')->default(false);
            $table->timestamps();
        });

        Schema::create('urun_ozellikleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->string('ozellik_adi', 100);
            $table->string('ozellik_degeri', 200);
            $table->unsignedInteger('sira')->default(0);
        });

        Schema::create('urun_hata_bildirimleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->string('secimler')->nullable();
            $table->text('notlar')->nullable();
            $table->timestamps();
        });

        Schema::create('kullanici_profilleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('rol', 10)->default('MUSTERI');
            $table->string('telefon', 15)->nullable();
            $table->text('adres')->nullable();
            $table->string('sehir', 50)->nullable();
            $table->string('posta_kodu', 10)->nullable();
            $table->string('dil', 5)->default('tr');
            $table->boolean('bildirim_eposta')->default(true);
            $table->boolean('bildirim_sms')->default(false);
            $table->boolean('kampanya_eposta')->default(false);
            $table->boolean('kvkk_onay')->default(false);
            $table->timestamp('kvkk_onay_tarihi')->nullable();
            $table->timestamps();
        });

        Schema::create('eposta_dogrulama_tokenlari', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('token', 64)->unique();
            $table->timestamps();
        });

        Schema::create('telefon_dogrulama_kodlari', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('telefon', 20);
            $table->string('kod', 6);
            $table->timestamps();
        });

        Schema::create('kullanici_adresleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('baslik', 50);
            $table->string('ad_soyad', 120);
            $table->string('telefon', 20);
            $table->string('il', 50);
            $table->string('ilce', 50);
            $table->text('adres');
            $table->string('posta_kodu', 10)->nullable();
            $table->boolean('varsayilan')->default(false);
            $table->timestamps();
        });

        Schema::create('kayitli_kartlar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kart_uzerindeki_isim', 100)->nullable();
            $table->string('kart_adi', 50);
            $table->string('son_dort', 4);
            $table->string('kart_tipi', 20)->default('DIGER');
            $table->boolean('varsayilan')->default(false);
            $table->timestamps();
        });

        Schema::create('satici_basvurulari', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('durum', 20)->default('BEKLEMEDE');
            $table->text('aciklama')->nullable();
            $table->text('admin_notu')->nullable();
            $table->timestamps();
        });

        Schema::create('satici_mesajlari', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('baslik', 200);
            $table->text('mesaj');
            $table->boolean('okundu')->default(false);
            $table->timestamps();
        });

        Schema::create('musteriden_saticiya_mesajlar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('satici_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('urun_id')->nullable()->constrained('urunler')->nullOnDelete();
            $table->text('mesaj');
            $table->boolean('okundu')->default(false);
            $table->timestamps();
        });

        Schema::create('gecmis_urunler', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->timestamp('baktigi_tarih')->useCurrent();
            $table->unique(['user_id', 'urun_id']);
        });

        Schema::create('indirim_kuponlari', function (Blueprint $table) {
            $table->id();
            $table->string('kod', 20)->unique();
            $table->string('aciklama', 200)->nullable();
            $table->string('indirim_turu', 10);
            $table->decimal('indirim_degeri', 10, 2);
            $table->decimal('minimum_tutar', 10, 2)->default(0);
            $table->boolean('aktif')->default(true);
            $table->dateTime('baslangic_tarihi');
            $table->dateTime('bitis_tarihi');
            $table->timestamps();
        });

        Schema::create('favoriler', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'urun_id']);
        });

        Schema::create('koleksiyonlar', function (Blueprint $table) {
            $table->id();
            $table->string('ad', 200);
            $table->text('aciklama')->nullable();
            $table->string('resim')->nullable();
            $table->boolean('aktif')->default(true);
            $table->string('slug')->unique()->nullable();
            $table->timestamps();
        });

        Schema::create('koleksiyon_urunleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('koleksiyon_id')->constrained('koleksiyonlar')->cascadeOnDelete();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->unsignedInteger('sira')->default(0);
            $table->unique(['koleksiyon_id', 'urun_id']);
        });

        Schema::create('bannerlar', function (Blueprint $table) {
            $table->id();
            $table->string('baslik', 200);
            $table->text('aciklama')->nullable();
            $table->string('resim');
            $table->string('buton_metni', 50)->nullable();
            $table->string('buton_url')->nullable();
            $table->boolean('aktif')->default(true);
            $table->unsignedInteger('sira')->default(0);
            $table->string('sayfa_turu', 10)->default('ANA');
            $table->timestamps();
        });

        Schema::create('kargo_bilgileri', function (Blueprint $table) {
            $table->id();
            $table->string('ad', 100);
            $table->text('aciklama')->nullable();
            $table->decimal('ucretsiz_kargo_minimum_tutar', 10, 2)->default(0);
            $table->decimal('kargo_ucreti', 10, 2)->default(0);
            $table->unsignedInteger('tahmini_teslimat_suresi')->default(2);
            $table->boolean('aktif')->default(true);
        });

        Schema::create('odeme_secenekleri', function (Blueprint $table) {
            $table->id();
            $table->string('ad', 100);
            $table->text('aciklama')->nullable();
            $table->string('ikon', 50)->nullable();
            $table->boolean('kart_gerekli')->default(false);
            $table->boolean('aktif')->default(true);
            $table->unsignedInteger('sira')->default(0);
        });

        Schema::create('bankalar', function (Blueprint $table) {
            $table->id();
            $table->string('ad', 80);
            $table->string('logo')->nullable();
            $table->unsignedInteger('sira')->default(0);
        });

        Schema::create('satici_taksit_ayarlari', function (Blueprint $table) {
            $table->id();
            $table->foreignId('satici_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('banka_id')->constrained('bankalar')->cascadeOnDelete();
            $table->unsignedInteger('taksit_sayisi');
            $table->decimal('faiz_orani', 5, 2)->default(0);
            $table->unique(['satici_id', 'banka_id', 'taksit_sayisi']);
        });

        Schema::create('urun_taksit_ayarlari', function (Blueprint $table) {
            $table->id();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->foreignId('banka_id')->constrained('bankalar')->cascadeOnDelete();
            $table->unsignedInteger('taksit_sayisi');
            $table->decimal('faiz_orani', 5, 2)->default(0);
            $table->unique(['urun_id', 'banka_id', 'taksit_sayisi']);
        });

        Schema::create('sepetler', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('session_key', 40)->nullable();
            $table->timestamps();
        });

        Schema::create('sepet_itemleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sepet_id')->constrained('sepetler')->cascadeOnDelete();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->unsignedInteger('adet')->default(1);
            $table->string('beden', 10)->nullable();
            $table->timestamps();
            $table->unique(['sepet_id', 'urun_id', 'beden']);
        });

        Schema::create('siparisler', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('siparis_no', 20)->unique();
            $table->string('ad', 100);
            $table->string('soyad', 100);
            $table->string('email');
            $table->string('telefon', 15);
            $table->text('adres');
            $table->string('sehir', 50);
            $table->string('posta_kodu', 10)->nullable();
            $table->foreignId('kargo_bilgisi_id')->nullable()->constrained('kargo_bilgileri')->nullOnDelete();
            $table->foreignId('odeme_secenegi_id')->nullable()->constrained('odeme_secenekleri')->nullOnDelete();
            $table->foreignId('indirim_kuponu_id')->nullable()->constrained('indirim_kuponlari')->nullOnDelete();
            $table->string('kart_sahibi_adi', 100)->nullable();
            $table->string('kart_son_dort', 4)->nullable();
            $table->string('durum', 20)->default('BEKLEMEDE');
            $table->decimal('toplam_tutar', 10, 2);
            $table->decimal('kargo_ucreti', 10, 2)->default(0);
            $table->decimal('indirim_tutari', 10, 2)->default(0);
            $table->string('kargo_takip_no', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('siparis_itemleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siparis_id')->constrained('siparisler')->cascadeOnDelete();
            $table->foreignId('urun_id')->constrained('urunler')->cascadeOnDelete();
            $table->unsignedInteger('adet');
            $table->string('beden', 10)->nullable();
            $table->decimal('birim_fiyat', 10, 2);
            $table->decimal('toplam_fiyat', 10, 2);
            $table->string('satici_durum', 20)->default('BEKLEMEDE');
            $table->string('satici_not', 200)->nullable();
        });

        Schema::create('kullanici_kupon_kullanimlari', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kupon_id')->constrained('indirim_kuponlari')->cascadeOnDelete();
            $table->foreignId('siparis_id')->nullable()->constrained('siparisler')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siparis_itemleri');
        Schema::dropIfExists('siparisler');
        Schema::dropIfExists('sepet_itemleri');
        Schema::dropIfExists('sepetler');
        Schema::dropIfExists('urun_taksit_ayarlari');
        Schema::dropIfExists('satici_taksit_ayarlari');
        Schema::dropIfExists('bankalar');
        Schema::dropIfExists('odeme_secenekleri');
        Schema::dropIfExists('kargo_bilgileri');
        Schema::dropIfExists('bannerlar');
        Schema::dropIfExists('koleksiyon_urunleri');
        Schema::dropIfExists('koleksiyonlar');
        Schema::dropIfExists('favoriler');
        Schema::dropIfExists('kullanici_kupon_kullanimlari');
        Schema::dropIfExists('indirim_kuponlari');
        Schema::dropIfExists('gecmis_urunler');
        Schema::dropIfExists('musteriden_saticiya_mesajlar');
        Schema::dropIfExists('satici_mesajlari');
        Schema::dropIfExists('satici_basvurulari');
        Schema::dropIfExists('kayitli_kartlar');
        Schema::dropIfExists('kullanici_adresleri');
        Schema::dropIfExists('telefon_dogrulama_kodlari');
        Schema::dropIfExists('eposta_dogrulama_tokenlari');
        Schema::dropIfExists('kullanici_profilleri');
        Schema::dropIfExists('urun_hata_bildirimleri');
        Schema::dropIfExists('urun_ozellikleri');
        Schema::dropIfExists('yorumlar');
        Schema::dropIfExists('urun_resimleri');
        Schema::dropIfExists('urun_bedenleri');
        Schema::dropIfExists('urunler');
        Schema::dropIfExists('markalar');
        Schema::dropIfExists('alt_kategoriler');
        Schema::dropIfExists('kategoriler');
        Schema::dropIfExists('site_ayarlari');
        Schema::dropIfExists('users');
    }
};
