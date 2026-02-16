@extends('base')

@section('title', 'Gizlilik Politikası - ' . (optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar'))
@section('body_class', 'static-page-body')
@section('content')
<div class="static-page-modern">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="mb-2">Gizlilik Politikası</h1>
            <p class="text-muted mb-4">Son güncelleme: {{ now()->translatedFormat('d F Y') }}</p>
            <hr class="my-4">

            <div class="legal-content">
                <p class="lead">{{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }} olarak kişisel verilerinizin güvenliği ve gizliliği önceliğimizdir. Bu politika, 6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) ve ilgili mevzuata uygun olarak verilerinizin nasıl toplandığını, işlendiğini, saklandığını ve hangi haklara sahip olduğunuzu açıklamaktadır.</p>

                <h2 class="h5 mt-4 mb-2">1. Veri Sorumlusu</h2>
                <p>Kişisel verileriniz, veri sorumlusu sıfatıyla {{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }} tarafından işlenmektedir. Bu kapsamda sorularınız ve talepleriniz için <a href="{{ route('iletisim') }}">İletişim</a> sayfamızdan veya e-posta ile bize ulaşabilirsiniz.</p>

                <h2 class="h5 mt-4 mb-2">2. Toplanan Kişisel Veriler ve İşleme Amaçları</h2>
                <ul>
                    <li><strong>Kimlik ve iletişim bilgileri:</strong> Ad, soyadı, e-posta adresi, telefon numarası — Sipariş süreci, hesap yönetimi, müşteri hizmetleri ve yasal bildirimler için.</li>
                    <li><strong>Adres bilgileri:</strong> Teslimat ve fatura adresi — Sipariş teslimatı ve fatura düzenleme için.</li>
                    <li><strong>Ödeme bilgileri:</strong> Ödeme işlemi, kredi kartı bilgileri ödeme hizmeti sağlayıcıları (PCI-DSS uyumlu) üzerinden işlenir; kart numarası vb. sunucularımızda saklanmaz.</li>
                    <li><strong>Hesap ve işlem verileri:</strong> Giriş bilgileri, sipariş geçmişi, sepet ve favori verileri — Hizmet sunumu ve iyileştirme için.</li>
                    <li><strong>Çerez ve teknik veriler:</strong> IP adresi, tarayıcı türü, oturum süresi, sayfa görüntüleme — Site güvenliği, analiz ve kullanıcı deneyiminin iyileştirilmesi için.</li>
                </ul>

                <h2 class="h5 mt-4 mb-2">3. Verilerin İşlenme Hukuki Sebepleri</h2>
                <p>Kişisel verileriniz; sözleşmenin ifası (satış, teslimat), hukuki yükümlülüklerimiz (vergi, tüketici mevzuatı), meşru menfaat (güvenlik, fraud önleme) ve açık rızanız (pazarlama, çerez tercihleri) kapsamında işlenmektedir.</p>

                <h2 class="h5 mt-4 mb-2">4. Verilerin Saklama Süresi</h2>
                <p>Yasal saklama süreleri (ticari defterler, vergi mevzuatı vb.) ve tüketici haklarından doğan taleplerin karşılanması için gerekli süre boyunca verileriniz saklanır. Süre sonunda veriler silinir veya anonim hale getirilir.</p>

                <h2 class="h5 mt-4 mb-2">5. Verilerin Aktarılması</h2>
                <p>Verileriniz yalnızca hizmet aldığımız taraflarla (kargo firmaları, ödeme kuruluşları, IT hizmet sağlayıcıları) sözleşmesel yükümlülükler çerçevesinde ve gerekli ölçüde paylaşılır. Yurt dışına aktarım yapılıyorsa KVKK'da öngörülen güvenceler sağlanır.</p>

                <h2 class="h5 mt-4 mb-2">6. Çerezler (Cookies)</h2>
                <p>Sitemizde zorunlu çerezler (oturum, güvenlik) ve işlevsel/analitik çerezler kullanılabilir. Tarayıcı ayarlarınızdan çerez tercihlerinizi yönetebilirsiniz; bazı çerezleri kapatmanız site işlevlerini kısıtlayabilir.</p>

                <h2 class="h5 mt-4 mb-2">7. KVKK Kapsamındaki Haklarınız</h2>
                <p>Kanun uyarınca kişisel verilerinizin:</p>
                <ul>
                    <li>İşlenip işlenmediğini öğrenme, işlenmişse buna ilişkin bilgi talep etme,</li>
                    <li>İşlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme,</li>
                    <li>Yurt içinde veya yurt dışında aktarıldığı üçüncü kişileri bilme,</li>
                    <li>Eksik veya yanlış işlenmişse düzeltilmesini isteme,</li>
                    <li>KVKK 7. maddesinde sayılan şartlar çerçevesinde silinmesini veya yok edilmesini isteme,</li>
                    <li>Otomatik sistemler vasıtasıyla analiz edilmesi suretiyle aleyhinize bir sonucun ortaya çıkmasına itiraz etme,</li>
                    <li>Kanuna aykırı işlenmesi sebebiyle zarara uğramanız hâlinde zararın giderilmesini talep etme</li>
                </ul>
                <p>haklarına sahipsiniz. Başvurularınızı <a href="{{ route('iletisim') }}">İletişim</a> sayfamızdan veya kayıtlı e-posta adresiniz üzerinden yapabilirsiniz; talebiniz en kısa sürede ve en geç 30 gün içinde sonuçlandırılacaktır.</p>

                <h2 class="h5 mt-4 mb-2">8. Güvenlik</h2>
                <p>Kişisel verileriniz teknik ve idari tedbirlerle korunmaktadır: erişim kısıtlamaları, güvenli iletişim (HTTPS), düzenli güvenlik değerlendirmeleri. Ödeme işlemleri güvenli ödeme altyapıları üzerinden gerçekleştirilmektedir.</p>

                <h2 class="h5 mt-4 mb-2">9. Politika Güncellemeleri</h2>
                <p>Bu gizlilik politikası yasal düzenlemelere veya iş süreçlerimize göre güncellenebilir. Önemli değişiklikler sitede veya e-posta ile duyurulacaktır. Güncel metin her zaman bu sayfada yer alacaktır.</p>

                <h2 class="h5 mt-4 mb-2">10. İletişim</h2>
                <p>Gizlilik ve kişisel verilerinizle ilgili soru veya talepleriniz için:</p>
                <p class="mb-0"><a href="{{ route('iletisim') }}" class="btn btn-outline-danger">İletişim sayfasına git</a></p>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
