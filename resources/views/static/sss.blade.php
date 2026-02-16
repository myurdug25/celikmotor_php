@extends('base')

@section('title', 'Sık Sorulan Sorular - ' . (optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar'))
@section('body_class', 'static-page-body')

@section('content')
<div class="static-page-modern">
    <div class="static-page-header">
        <h1 class="static-page-title">Sık Sorulan Sorular</h1>
        <p class="static-page-lead">Merak ettiklerinizin yanıtlarını burada bulabilirsiniz.</p>
    </div>
    <div class="static-accordion-modern">
        <div class="accordion" id="sssAccordion">
            <div class="accordion-item static-accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#s1">Siparişimi nasıl takip ederim?</button>
                </h2>
                <div id="s1" class="accordion-collapse collapse show" data-bs-parent="#sssAccordion">
                    <div class="accordion-body">Giriş yaptıktan sonra "Hesabım" → "Siparişlerim" sayfasından sipariş durumunu ve kargo bilgilerini görebilirsiniz.</div>
                </div>
            </div>
            <div class="accordion-item static-accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s2">Ödeme seçenekleri nelerdir?</button>
                </h2>
                <div id="s2" class="accordion-collapse collapse" data-bs-parent="#sssAccordion">
                    <div class="accordion-body">Kredi kartı, havale/EFT ve kapıda ödeme seçenekleri sunulmaktadır. Güvenli ödeme altyapısı kullanılmaktadır.</div>
                </div>
            </div>
            <div class="accordion-item static-accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s3">Ürün iade süresi ne kadardır?</button>
                </h2>
                <div id="s3" class="accordion-collapse collapse" data-bs-parent="#sssAccordion">
                    <div class="accordion-body">Teslim tarihinden itibaren 14 gün içinde iade yapabilirsiniz. Ürün kullanılmamış ve orijinal ambalajında olmalıdır.</div>
                </div>
            </div>
            <div class="accordion-item static-accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s4">Kargo ücreti ne kadar?</button>
                </h2>
                <div id="s4" class="accordion-collapse collapse" data-bs-parent="#sssAccordion">
                    <div class="accordion-body">Belirli bir tutarın üzerindeki siparişlerde kargo ücretsizdir. Altındaki siparişlerde kargo ücreti sepette gösterilir.</div>
                </div>
            </div>
            <div class="accordion-item static-accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s5">Garanti koşulları nelerdir?</button>
                </h2>
                <div id="s5" class="accordion-collapse collapse" data-bs-parent="#sssAccordion">
                    <div class="accordion-body">Ürünlerimiz üretici garantisi kapsamındadır. Garanti süresi ve koşullar ürün sayfasında belirtilir.</div>
                </div>
            </div>
        </div>
    </div>
    <div class="static-cta-section text-center mt-5">
        <p class="text-muted mb-3">Sorunuz mu var?</p>
        <a href="{{ route('iletisim') }}" class="btn btn-primary btn-static-cta">İletişime Geçin</a>
    </div>
</div>
@endsection
