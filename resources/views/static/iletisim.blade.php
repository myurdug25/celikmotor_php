@extends('base')

@section('title', 'İletişim - ' . (optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar'))
@section('body_class', 'static-page-body iletisim-page')

@section('content')
<div class="iletisim-page-modern">
    <div class="container">
        <div class="iletisim-header text-center">
            <h1 class="iletisim-page-title">Bize Ulaşın</h1>
            <p class="iletisim-page-lead">Sorularınız, önerileriniz veya sipariş takibi için bize yazın. En kısa sürede size dönüş yapacağız.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success iletisim-alert" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger iletisim-alert" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif

        @if(optional($site_ayari)->telefon || optional($site_ayari)->email || optional($site_ayari)->adres)
        <div class="iletisim-contact-row row g-3 justify-content-center mb-5">
            @if(optional($site_ayari)->telefon)
            <div class="col-12 col-sm-6 col-md-4">
                <a href="tel:{{ preg_replace('/\s+/', '', optional($site_ayari)->telefon) }}" class="iletisim-contact-card">
                    <div class="iletisim-contact-icon"><i class="fas fa-phone-alt"></i></div>
                    <h3>Telefon</h3>
                    <p class="mb-0">{{ optional($site_ayari)->telefon }}</p>
                </a>
            </div>
            @endif
            @if(optional($site_ayari)->email)
            <div class="col-12 col-sm-6 col-md-4">
                <a href="mailto:{{ optional($site_ayari)->email }}" class="iletisim-contact-card">
                    <div class="iletisim-contact-icon"><i class="fas fa-envelope"></i></div>
                    <h3>E-posta</h3>
                    <p class="mb-0">{{ optional($site_ayari)->email }}</p>
                </a>
            </div>
            @endif
            @if(optional($site_ayari)->adres)
            <div class="col-12 col-sm-6 col-md-4">
                <div class="iletisim-contact-card iletisim-contact-card-static">
                    <div class="iletisim-contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h3>Adres</h3>
                    <p class="mb-0">{{ optional($site_ayari)->adres }}</p>
                </div>
            </div>
            @endif
        </div>
        @endif

        <div class="iletisim-form-container">
            <div class="iletisim-form-box">
                <h2 class="iletisim-form-heading"><i class="fas fa-paper-plane me-2"></i>Mesaj Gönderin</h2>
                <form method="post" action="{{ route('iletisim') }}" class="iletisim-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Adınız Soyadınız <span class="text-danger">*</span></label>
                            <input type="text" name="adi" class="form-control" value="{{ old('adi') }}" placeholder="Adınız Soyadınız" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">E-posta <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="ornek@email.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Konu <span class="text-danger">*</span></label>
                            <input type="text" name="konu" class="form-control" value="{{ old('konu') }}" placeholder="Mesajınızın konusu" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Mesajınız <span class="text-danger">*</span></label>
                            <textarea name="mesaj" class="form-control" rows="5" placeholder="Mesajınızı buraya yazın..." required>{{ old('mesaj') }}</textarea>
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-dark btn-lg px-5 py-2 iletisim-btn-submit">
                                <i class="fas fa-paper-plane me-2"></i>Gönder
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
