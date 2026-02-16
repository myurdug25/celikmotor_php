@extends('base')

@section('title', 'Sipariş Oluştur')
@section('body_class', 'siparis-olustur-page-body')

@section('content')
<div class="siparis-olustur-modern">
    <div class="siparis-page-header">
        <h1><i class="fas fa-credit-card me-2"></i>Siparişi Tamamla</h1>
        <p class="text-muted">Teslimat ve ödeme bilgilerinizi girin.</p>
    </div>

    <form method="post" action="{{ route('siparis_olustur') }}" id="siparisForm">
        @csrf
        <div class="siparis-layout">
            <div class="siparis-form-col">
                <div class="siparis-card">
                    <h3 class="siparis-card-title"><i class="fas fa-user me-2"></i>İletişim Bilgileri</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Ad *</label>
                            <input type="text" name="ad" class="form-control" value="{{ old('ad', auth()->user()->name ?? '') }}" required placeholder="Adınız">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Soyad *</label>
                            <input type="text" name="soyad" class="form-control" value="{{ old('soyad') }}" required placeholder="Soyadınız">
                        </div>
                        <div class="col-12">
                            <label class="form-label">E-posta *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required placeholder="ornek@email.com">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Telefon *</label>
                            <input type="tel" name="telefon" class="form-control" value="{{ old('telefon') }}" required placeholder="05XX XXX XX XX">
                        </div>
                    </div>
                </div>

                <div class="siparis-card">
                    <h3 class="siparis-card-title"><i class="fas fa-map-marker-alt me-2"></i>Teslimat Adresi</h3>
                    <div class="mb-3">
                        <label class="form-label">Adres *</label>
                        <textarea name="adres" class="form-control" rows="3" required placeholder="Mahalle, sokak, bina no, daire no">{{ old('adres') }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Şehir *</label>
                            <input type="text" name="sehir" class="form-control" value="{{ old('sehir') }}" required placeholder="İl">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Posta Kodu</label>
                            <input type="text" name="posta_kodu" class="form-control" value="{{ old('posta_kodu') }}" placeholder="34000">
                        </div>
                    </div>
                </div>

                <div class="siparis-card">
                    <h3 class="siparis-card-title"><i class="fas fa-truck me-2"></i>Kargo</h3>
                    <select name="kargo_bilgisi_id" id="kargoSelect" class="form-select" required>
                        @foreach($kargoBilgileri as $k)
                        <option value="{{ $k->id }}" data-ucret="{{ $k->kargo_ucreti }}" data-min="{{ $k->ucretsiz_kargo_minimum_tutar }}">
                            {{ $k->ad }}
                            @if($k->ucretsiz_kargo_minimum_tutar > 0)
                                — {{ number_format($k->ucretsiz_kargo_minimum_tutar, 0, ',', '.') }} ₺ üzeri ücretsiz
                            @else
                                — {{ number_format($k->kargo_ucreti, 2, ',', '.') }} ₺
                            @endif
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="siparis-card" id="odemeKartWrap">
                    <h3 class="siparis-card-title"><i class="fas fa-credit-card me-2"></i>Ödeme</h3>
                    <div class="mb-3">
                        <label class="form-label">Ödeme Yöntemi *</label>
                        <select name="odeme_secenegi_id" id="odemeSecenek" class="form-select" required>
                            @foreach($odemeSecenekleri as $o)
                            <option value="{{ $o->id }}" data-kart="{{ $o->kart_gerekli ? '1' : '0' }}">{{ $o->ad }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="kartBilgileri" class="siparis-kart-wrap">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Kart Üzerindeki İsim *</label>
                                <input type="text" name="kart_sahibi_adi" class="form-control kart-field" value="{{ old('kart_sahibi_adi') }}" placeholder="AD SOYAD" maxlength="100">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Kart Numarası *</label>
                                <input type="text" name="kart_no" id="kartNo" class="form-control kart-field" value="{{ old('kart_no') }}" placeholder="0000 0000 0000 0000" maxlength="19" autocomplete="cc-number">
                                <input type="hidden" name="kart_son_dort" id="kartSonDort" value="{{ old('kart_son_dort') }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Son Kullanma *</label>
                                <input type="text" name="kart_sk" id="kartSk" class="form-control kart-field" value="{{ old('kart_sk') }}" placeholder="AA/YY" maxlength="5" autocomplete="cc-exp">
                            </div>
                            <div class="col-6">
                                <label class="form-label">CVV *</label>
                                <input type="text" name="kart_cvv" id="kartCvv" class="form-control kart-field" value="{{ old('kart_cvv') }}" placeholder="000" maxlength="4" autocomplete="cc-csc">
                            </div>
                            @if(count($taksitSecenekleri ?? []) > 1)
                            <div class="col-12">
                                <label class="form-label">Taksit</label>
                                <select name="taksit_sayisi" class="form-select">
                                    @foreach($taksitSecenekleri ?? [1 => 'Tek Çekim'] as $t => $label)
                                    <option value="{{ $t }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <aside class="siparis-summary-col">
                <div class="siparis-summary-card sticky-summary">
                    <h3 class="summary-title">Sipariş Özeti</h3>
                    <div class="summary-items">
                        @foreach($sepet->itemler as $item)
                        <div class="summary-item">
                            <div class="summary-item-info">
                                <span class="summary-item-name">{{ $item->urun->ad }}</span>
                                <span class="summary-item-qty">x{{ $item->adet }} @if($item->beden)({{ $item->beden }})@endif</span>
                            </div>
                            <span class="summary-item-price">₺{{ number_format($item->araToplam(), 2, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="summary-rows">
                        <div class="summary-row">
                            <span>Ara Toplam</span>
                            <span id="araToplam">₺{{ number_format($sepet->toplamFiyat(), 2, ',', '.') }}</span>
                        </div>
                        <div class="summary-row" id="kargoRow">
                            <span>Kargo</span>
                            @php
                                $firstKargo = $kargoBilgileri->first();
                                $kargoUcreti = $firstKargo && $firstKargo->ucretsiz_kargo_minimum_tutar > 0 && $sepet->toplamFiyat() >= $firstKargo->ucretsiz_kargo_minimum_tutar
                                    ? 0 : ($firstKargo->kargo_ucreti ?? 0);
                            @endphp
                            <span id="kargoUcreti">₺{{ number_format($kargoUcreti, 2, ',', '.') }}</span>
                        </div>
                        <div class="summary-row summary-total">
                            <span>Toplam</span>
                            <span id="genelToplam">₺{{ number_format($sepet->toplamFiyat() + $kargoUcreti, 2, ',', '.') }}</span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-siparis-tamamla">
                        <i class="fas fa-lock me-2"></i>Güvenli Ödeme ile Siparişi Tamamla
                    </button>
                </div>
            </aside>
        </div>
    </form>
</div>

@push('extra_js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var araToplam = {{ $sepet->toplamFiyat() }};
    var kargoSelect = document.getElementById('kargoSelect');
    var odemeSecenek = document.getElementById('odemeSecenek');
    var kartBilgileri = document.getElementById('kartBilgileri');

    function guncelleToplam() {
        var sel = kargoSelect && kargoSelect.options[kargoSelect.selectedIndex];
        if (!sel) return;
        var ucret = parseFloat(sel.dataset.ucret || 0);
        var min = parseFloat(sel.dataset.min || 0);
        if (min > 0 && araToplam >= min) ucret = 0;
        var genel = araToplam + ucret;
        var kargoSpan = document.getElementById('kargoUcreti');
        var genelSpan = document.getElementById('genelToplam');
        if (kargoSpan) kargoSpan.textContent = '₺' + ucret.toFixed(2).replace('.', ',');
        if (genelSpan) genelSpan.textContent = '₺' + genel.toFixed(2).replace('.', ',');
    }

    function kartWrapToggle() {
        var sel = odemeSecenek && odemeSecenek.options[odemeSecenek.selectedIndex];
        var kartGerekli = sel && sel.dataset.kart === '1';
        if (kartBilgileri) kartBilgileri.style.display = kartGerekli ? 'block' : 'none';
        if (kartGerekli) {
            kartBilgileri.querySelectorAll('.kart-field').forEach(function(el) { el.required = true; });
        } else {
            kartBilgileri.querySelectorAll('.kart-field').forEach(function(el) { el.required = false; });
        }
    }

    if (kargoSelect) kargoSelect.addEventListener('change', guncelleToplam);
    if (odemeSecenek) {
        odemeSecenek.addEventListener('change', kartWrapToggle);
        kartWrapToggle();
    }

    document.getElementById('siparisForm').addEventListener('submit', function() {
        var odeme = document.getElementById('odemeSecenek');
        var kartGerekli = odeme && odeme.options[odeme.selectedIndex] && odeme.options[odeme.selectedIndex].dataset.kart === '1';
        if (!kartGerekli) {
            document.querySelectorAll('.kart-field').forEach(function(el){ el.removeAttribute('required'); });
        }
        var kn = document.getElementById('kartNo');
        var ksd = document.getElementById('kartSonDort');
        if (kn && ksd && kn.value) {
            var digits = kn.value.replace(/\D/g, '');
            ksd.value = digits.slice(-4);
        }
    });

    var kartNo = document.getElementById('kartNo');
    if (kartNo) {
        kartNo.addEventListener('input', function() {
            var v = this.value.replace(/\D/g, '');
            var formatted = v.replace(/(\d{4})(?=\d)/g, '$1 ');
            this.value = formatted.substring(0, 19);
            document.getElementById('kartSonDort').value = v.slice(-4);
        });
    }

    var kartSk = document.getElementById('kartSk');
    if (kartSk) {
        kartSk.addEventListener('input', function() {
            var v = this.value.replace(/\D/g, '');
            if (v.length >= 2) this.value = v.substring(0,2) + '/' + v.substring(2,4);
            else this.value = v;
        });
    }
});
</script>
@endpush
@endsection
