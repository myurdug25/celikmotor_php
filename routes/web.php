<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/admin.php';
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UrunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HesabimController;
use App\Http\Controllers\SepetController;
use App\Http\Controllers\SiparisController;
use App\Http\Controllers\SaticiController;

// Ana sayfa
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/robots.txt', [HomeController::class, 'robotsTxt']);

// Kategoriler
Route::get('/kategoriler/', [UrunController::class, 'kategoriListesi'])->name('kategori_listesi_ana');
Route::get('/urunler/', [UrunController::class, 'urunListesi'])->name('urun_listesi');
Route::get('/urunler/kategoriler/', [UrunController::class, 'kategoriListesi'])->name('kategori_listesi');
Route::get('/urunler/kategori/{slug}/', [UrunController::class, 'kategoriDetay'])->name('kategori_detay');
Route::get('/urunler/alt-kategori/{slug}/', [UrunController::class, 'altKategoriDetay'])->name('alt_kategori_detay');
Route::get('/urunler/tum-kategoriler/', [UrunController::class, 'kategoriVeAltKategoriler'])->name('tum_kategoriler');
Route::get('/urunler/markalar/', [UrunController::class, 'markaListesi'])->name('marka_listesi');
Route::get('/urunler/marka/{id}/', [UrunController::class, 'markaDetay'])->name('marka_detay');
Route::get('/urunler/indirimdekiler/', [UrunController::class, 'indirimUrunleri'])->name('indirim_urunleri');
Route::get('/urunler/koleksiyon/{slug}/', [UrunController::class, 'koleksiyonDetay'])->name('koleksiyon_detay');
Route::get('/urunler/arama/', [UrunController::class, 'arama'])->name('arama');

// Auth
Route::get('/urunler/giris/', [AuthController::class, 'giris'])->name('kullanici_giris')->middleware('guest');
Route::post('/urunler/giris/', [AuthController::class, 'girisPost']);
Route::get('/urunler/cikis/', [AuthController::class, 'cikis'])->name('kullanici_cikis');
Route::get('/urunler/kayit/', [AuthController::class, 'kayit'])->name('kullanici_kayit')->middleware('guest');
Route::post('/urunler/kayit/', [AuthController::class, 'kayitPost']);
Route::get('/urunler/eposta-dogrula/{token}/', [AuthController::class, 'epostaDogrula'])->name('eposta_dogrula');

// Profil yönlendirme (Django uyumlu)
Route::get('/urunler/profil/', fn () => redirect()->route('hesabim_anasayfa'))->name('profil')->middleware('auth');

// Hesabım
Route::middleware('auth')->group(function () {
    Route::get('/urunler/hesabim/', [HesabimController::class, 'anasayfa'])->name('hesabim_anasayfa');
    Route::match(['get','post'], '/urunler/hesabim/bilgilerim/', [HesabimController::class, 'bilgilerim'])->name('hesabim_bilgilerim');
    Route::post('/urunler/hesabim/telefon-kod-gonder/', [HesabimController::class, 'telefonKodGonder'])->name('hesabim_telefon_kod_gonder');
    Route::post('/urunler/hesabim/telefon-dogrula/', [HesabimController::class, 'telefonDogrula'])->name('hesabim_telefon_dogrula');
    Route::get('/urunler/hesabim/adresler/', [HesabimController::class, 'adresler'])->name('hesabim_adresler');
    Route::match(['get','post'], '/urunler/hesabim/adres/ekle/', [HesabimController::class, 'adresEkle'])->name('hesabim_adres_ekle');
    Route::match(['get','post'], '/urunler/hesabim/adres/{id}/duzenle/', [HesabimController::class, 'adresDuzenle'])->name('hesabim_adres_duzenle');
    Route::post('/urunler/hesabim/adres/{id}/sil/', [HesabimController::class, 'adresSil'])->name('hesabim_adres_sil');
    Route::get('/urunler/hesabim/kartlar/', [HesabimController::class, 'kartlar'])->name('hesabim_kartlar');
    Route::match(['get','post'], '/urunler/hesabim/kart/ekle/', [HesabimController::class, 'kartEkle'])->name('hesabim_kart_ekle');
    Route::post('/urunler/hesabim/kart/{id}/sil/', [HesabimController::class, 'kartSil'])->name('hesabim_kart_sil');
    Route::match(['get','post'], '/urunler/hesabim/eposta/', [HesabimController::class, 'epostaDegistir'])->name('hesabim_eposta_degistir');
    Route::match(['get','post'], '/urunler/hesabim/sifre/', [HesabimController::class, 'sifreDegistir'])->name('hesabim_sifre_degistir');
    Route::match(['get','post'], '/urunler/hesabim/kvkk/', [HesabimController::class, 'kvkk'])->name('hesabim_kvkk');
    Route::match(['get','post'], '/urunler/hesabim/bildirimler/', [HesabimController::class, 'bildirimler'])->name('hesabim_bildirimler');
    Route::get('/urunler/hesabim/kuponlar/', [HesabimController::class, 'kuponlar'])->name('hesabim_kuponlar');
    Route::match(['get','post'], '/urunler/hesabim/mesajlar/', [HesabimController::class, 'mesajlar'])->name('hesabim_mesajlar');
    Route::get('/urunler/hesabim/mesaj/{id}/okundu/', [HesabimController::class, 'mesajOkundu'])->name('hesabim_mesaj_okundu');
    Route::get('/urunler/hesabim/gecmis/', [HesabimController::class, 'gecmis'])->name('hesabim_gecmis');
    Route::match(['get','post'], '/urunler/hesabim/dil/', [HesabimController::class, 'dil'])->name('hesabim_dil');
});

// Sepet
Route::get('/urunler/sepet/', [SepetController::class, 'goster'])->name('sepet');
Route::post('/urunler/sepet/ekle/{urun_id}/', [SepetController::class, 'ekle'])->name('sepet_ekle');
Route::post('/urunler/sepet/guncelle/{item_id}/', [SepetController::class, 'guncelle'])->name('sepet_guncelle');
Route::post('/urunler/sepet/sil/{item_id}/', [SepetController::class, 'sil'])->name('sepet_sil');

// Sipariş
Route::get('/urunler/siparis/olustur/', [SiparisController::class, 'olustur'])->name('siparis_olustur');
Route::post('/urunler/siparis/olustur/', [SiparisController::class, 'olusturPost']);
Route::get('/urunler/siparis/{siparis_no}/', [SiparisController::class, 'detay'])->name('siparis_detay');
Route::get('/urunler/siparislerim/', [SiparisController::class, 'siparislerim'])->name('siparislerim')->middleware('auth');
Route::post('/urunler/siparis/iptal/{siparis_no}/', [SiparisController::class, 'iptal'])->name('siparis_iptal')->middleware('auth');

// İptal / İade talepleri
Route::middleware('auth')->prefix('urunler/iptal-iade/')->group(function () {
    Route::get('/', [\App\Http\Controllers\IptalIadeController::class, 'index'])->name('iptal_iade_index');
    Route::get('/olustur/{siparis_item_id}', [\App\Http\Controllers\IptalIadeController::class, 'olusturForm'])->name('iptal_iade_olustur');
    Route::post('/olustur/', [\App\Http\Controllers\IptalIadeController::class, 'olusturPost'])->name('iptal_iade_olustur_post');
});

// Favoriler (liste auth gerekli; ekle/sil zaten controller'da yönlendiriyor)
Route::get('/urunler/favoriler/', [UrunController::class, 'favoriler'])->name('favoriler');
Route::post('/urunler/favori/ekle/{urun_id}/', [UrunController::class, 'favoriEkle'])->name('favori_ekle');
Route::post('/urunler/favori/sil/{urun_id}/', [UrunController::class, 'favoriSil'])->name('favori_sil');

// Satıcı paneli
Route::middleware(['auth', 'satici'])->prefix('urunler/satici-paneli/')->group(function () {
    Route::get('/', [SaticiController::class, 'panel'])->name('satici_paneli');
    Route::get('/satislarim/', [SaticiController::class, 'satislarim'])->name('satici_satislarim');
    Route::get('/siparisler/', [SaticiController::class, 'siparisler'])->name('satici_siparisler');
    Route::match(['get','post'], '/siparis/{siparis_no}/', [SaticiController::class, 'siparisDetay'])->name('satici_siparis_detay');
    Route::match(['get','post'], '/urun-ekle/', [SaticiController::class, 'urunEkle'])->name('satici_urun_ekle');
    Route::match(['get','post'], '/urun/{id}/duzenle/', [SaticiController::class, 'urunDuzenle'])->name('satici_urun_duzenle');
    Route::post('/urun/{id}/sil/', [SaticiController::class, 'urunSil'])->name('satici_urun_sil');
    Route::match(['get','post'], '/taksit-ayarlari/', [SaticiController::class, 'taksitAyarlari'])->name('satici_taksit_ayarlari');
    Route::post('/taksit-ayari/{id}/sil/', [SaticiController::class, 'taksitAyariSil'])->name('satici_taksit_ayari_sil');
    Route::match(['get','post'], '/iptal-talepleri/', [SaticiController::class, 'iptalTalepleri'])->name('satici_iptal_talepleri');
});
Route::get('/urunler/satici-basvuru/', [SaticiController::class, 'basvuru'])->name('satici_basvuru')->middleware('auth');
Route::post('/urunler/satici-basvuru/', [SaticiController::class, 'basvuruPost'])->middleware('auth');

// Ürün işlemleri (yorum, mesaj, hata bildirimi)
Route::post('/urunler/urun/{urun_id}/yorum-ekle/', [UrunController::class, 'yorumEkle'])->name('urun_yorum_ekle')->middleware('auth');
Route::post('/urunler/urun/{urun_id}/saticiya-mesaj/', [UrunController::class, 'saticiyaMesaj'])->name('saticiya_mesaj_gonder')->middleware('auth');
Route::post('/urunler/urun/{urun_id}/hata-bildirimi/', [UrunController::class, 'hataBildirimi'])->name('urun_hata_bildirimi');

// Chatbot API (JSON) - rate limit 60/dk
Route::post('/urunler/api/chatbot/', [UrunController::class, 'chatbotApi'])->name('chatbot_api')->middleware('throttle:60,1');

// Ürün detay (en sonda - slug çakışması önlenir)
Route::get('/urunler/{slug}/', [UrunController::class, 'urunDetay'])->name('urun_detay');

// Statik sayfalar
Route::get('/hakkimizda/', [HomeController::class, 'hakkimizda'])->name('hakkimizda');
Route::get('/iletisim/', [HomeController::class, 'iletisim'])->name('iletisim');
Route::post('/iletisim/', [HomeController::class, 'iletisimPost']);
Route::get('/teslimat-iade/', [HomeController::class, 'teslimatIade'])->name('teslimat_iade');
Route::get('/sss/', [HomeController::class, 'sss'])->name('sss');
Route::get('/gizlilik/', [HomeController::class, 'gizlilik'])->name('gizlilik');
Route::get('/mesafeli-satis-sozlesmesi/', [HomeController::class, 'satisSozlesmesi'])->name('satis_sozlesmesi');
