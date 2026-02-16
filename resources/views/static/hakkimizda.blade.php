@extends('base')

@section('title', 'Hakkımızda - ' . (optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar'))
@section('body_class', 'static-page-body')

@section('content')
<div class="static-page-modern">
    <div class="static-page-header">
        <h1 class="static-page-title">Hakkımızda</h1>
        <p class="static-page-lead">{{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }}, motosiklet ve ATV tutkunları ile profesyonel kullanıcılar için yedek parça, ekipman ve aksesuar alanında güvenilir bir tedarik ortağı olarak hizmet vermektedir.</p>
    </div>
    <div class="static-page-content">
        <section class="static-section">
            <h2>Şirketimiz</h2>
            <p>{{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }}, sektördeki ihtiyaçları doğrudan müşteri odaklı çözümlerle karşılamak amacıyla kurulmuştur. Orijinal ve uyumlu parça seçenekleri, geniş ürün yelpazesi ve zamanında teslimat ilkeleriyle hem bireysel hem kurumsal müşterilerimize hizmet sunuyoruz.</p>
        </section>
        <section class="static-section">
            <h2>Misyonumuz</h2>
            <p>Motosiklet ve ATV kullanıcılarının ihtiyaç duyduğu orijinal ve kaliteli yedek parça ile ekipmanı, rekabetçi fiyat ve güvenilir teslimatla buluşturmak; güvenli sürüş ve araç performansı için gerekli tüm ürünleri tek çatı altında, kolay erişilebilir bir alışveriş deneyimiyle sunmaktır.</p>
        </section>
        <section class="static-section">
            <h2>Vizyonumuz</h2>
            <p>Türkiye'nin en tercih edilen motosiklet ve ATV yedek parça ve ekipman markalarından biri olmak; müşteri memnuniyetini ve sürdürülebilir büyümeyi ön planda tutarak sektörde güvenilir ve yenilikçi bir konumda yer almaktır.</p>
        </section>
        <section class="static-section">
            <h2>Değerlerimiz</h2>
            <ul class="static-list">
                <li><strong>Müşteri odaklılık:</strong> İhtiyaçlarınızı anlamak ve doğru ürün–hizmet kombinasyonunu sunmak önceliğimizdir.</li>
                <li><strong>Kalite ve güvenilirlik:</strong> Orijinal ve kaliteli ürün tedariki, satış öncesi ve sonrası destek ile güven oluşturuyoruz.</li>
                <li><strong>Şeffaflık:</strong> Fiyat, teslimat süresi ve iade koşulları konusunda net bilgi veriyoruz.</li>
                <li><strong>Sürekli gelişim:</strong> Ürün çeşitliliği, site deneyimi ve müşteri hizmetlerimizi sürekli iyileştiriyoruz.</li>
            </ul>
        </section>
        <section class="static-section">
            <h2>Neden Bizi Tercih Etmelisiniz?</h2>
            <ul class="static-list">
                <li>Geniş ürün yelpazesi ve marka çeşitliliği</li>
                <li>Orijinal ve kaliteli ürün garantisi</li>
                <li>Hızlı ve güvenli teslimat seçenekleri</li>
                <li>Uzman müşteri hizmetleri ve teknik destek</li>
                <li>Güvenli ödeme altyapısı ve tüketici haklarına uyum</li>
                <li>Kolay iade ve cayma hakkı kullanımı</li>
            </ul>
        </section>
        <section class="static-section static-cta">
            <p class="mb-3">Sorularınız, önerileriniz veya iş birliği talepleriniz için bize ulaşın.</p>
            <a href="{{ route('iletisim') }}" class="btn btn-primary btn-static-cta">Bize Ulaşın</a>
        </section>
    </div>
</div>
@endsection
