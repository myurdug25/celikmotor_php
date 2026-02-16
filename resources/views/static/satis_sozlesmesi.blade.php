@extends('base')

@section('title', 'Mesafeli Satış Sözleşmesi - ' . (optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar'))
@section('body_class', 'static-page-body')
@section('content')
<div class="static-page-modern">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="mb-2">Mesafeli Satış Sözleşmesi</h1>
            <p class="text-muted mb-4">Son güncelleme: {{ now()->translatedFormat('d F Y') }}</p>
            <hr class="my-4">

            <div class="legal-content">
                <p class="lead">Bu sözleşme, {{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }} ile sitemiz üzerinden alışveriş yapan Alıcı arasında 6502 sayılı Tüketicinin Korunması Hakkında Kanun ve Mesafeli Sözleşmeler Yönetmeliği hükümlerine uygun olarak elektronik ortamda akdedilir.</p>

                <h2 class="h5 mt-4 mb-2">1. Taraflar</h2>
                <p><strong>1.1. Satıcı:</strong> {{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }}. İletişim bilgileri sitede ve <a href="{{ route('iletisim') }}">İletişim</a> sayfasında yer almaktadır.</p>
                <p><strong>1.2. Alıcı:</strong> Sitede sipariş veren ve bu sözleşmeyi kabul eden gerçek veya tüzel kişi.</p>

                <h2 class="h5 mt-4 mb-2">2. Sözleşmenin Konusu</h2>
                <p>Bu sözleşme, Alıcının Satıcıya ait internet sitesinden elektronik ortamda siparişini verdiği ürün/ürünlerin satışı ve teslimatına ilişkin tarafların hak ve yükümlülüklerini düzenler.</p>

                <h2 class="h5 mt-4 mb-2">3. Ürün Bilgileri ve Fiyat</h2>
                <p>Ürünün türü, markası, miktarı, satış fiyatı ve varsa KDV dahil toplam bedel sipariş ekranında ve özet e-postasında belirtilir. Fiyatlar Türk Lirası (TRY) üzerindendir. Satıcı, önceden bildirmek kaydıyla fiyat ve ürün bilgilerinde değişiklik yapma hakkını saklı tutar; sipariş onayından sonra fiyat değişikliği yapılmaz.</p>

                <h2 class="h5 mt-4 mb-2">4. Sipariş ve Ödeme</h2>
                <p>Alıcı, siparişi tamamlayarak ödeme adımına geçtiğinde bu sözleşmeyi ve teslimat/iade koşullarını kabul etmiş sayılır. Ödeme; kredi kartı, banka kartı veya sitede sunulan diğer ödeme yöntemleriyle alınır. Ödeme bilgileri güvenli ödeme altyapıları üzerinden işlenir. Sipariş, ödemenin onaylanması ve stok uygunluğu ile kesinleşir; kesinleşme Alıcıya e-posta/SMS ile bildirilir.</p>

                <h2 class="h5 mt-4 mb-2">5. Teslimat</h2>
                <p>Teslimat süresi, teslimat bölgesi ve kargo ücreti sipariş sayfasında ve <a href="{{ route('teslimat_iade') }}">Teslimat ve İade</a> sayfasında açıklanır. Ürün, Alıcının belirttiği adrese veya anlaşılan yere teslim edilir. Teslimat sırasında hasarlı/eksik ürün tespit edilirse kargo yetkilisi ile tutanak tutulması Alıcının yararına olacaktır.</p>

                <h2 class="h5 mt-4 mb-2">6. Cayma Hakkı</h2>
                <p>Alıcı, ürünü teslim aldığı tarihten itibaren 14 gün içinde herhangi bir gerekçe göstermeksizin ve cezai şart ödemeksizin cayma hakkını kullanabilir. Cayma hakkının kullanılması için bu süre içinde Satıcıya (yazılı veya kalıcı veri saklayıcı ile) bildirimde bulunulması ve ürünün iade edilebilir nitelikte (kullanılmamış, orijinal ambalajında vb.) olması gerekir. Cayma hakkı kapsamı dışında kalan haller (özelleştirilmiş ürün, tüketici ihtiyacına özel hazırlanan ürün vb.) yasada belirtildiği şekilde uygulanır. İade kargo bedeli, yasal düzenlemelere uygun şekilde belirlenir.</p>

                <h2 class="h5 mt-4 mb-2">7. Garanti ve Ayıplı Mal</h2>
                <p>Satıcı, ürünün ayıpsız ve sözleşmeye uygun teslimini taahhüt eder. Ayıplı mal hâlinde Tüketici Kanunu ve ilgili mevzuat kapsamında seçimlik haklar (tamir, değişim, bedel indirimi, sözleşmeden dönme) uygulanır. Garanti süresi ve koşulları ürün bilgi sayfasında ve fatura/garanti belgelerinde yer alır.</p>

                <h2 class="h5 mt-4 mb-2">8. Şikâyet ve Uyuşmazlık</h2>
                <p>Alıcı, şikâyet ve taleplerini öncelikle Satıcıya iletecektir. Çözüm bulunamaması hâlinde Tüketici Hakem Heyetleri ve Tüketici Mahkemelerine başvurulabilir. Satıcının yerleşim yeri ve tüketici bilgilendirme bilgileri sitede ve iletişim sayfasında mevcuttur.</p>

                <h2 class="h5 mt-4 mb-2">9. Yürürlük</h2>
                <p>Bu sözleşme, Alıcı tarafından elektronik ortamda onaylandığı anda yürürlüğe girer. Sözleşmenin kabulü, sipariş özeti ekranındaki onay kutusunun işaretlenmesi ve siparişin tamamlanması ile gerçekleşir.</p>

                <p class="mt-4 mb-0"><a href="{{ route('iletisim') }}" class="btn btn-outline-danger">Sorularınız için iletişime geçin</a></p>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
