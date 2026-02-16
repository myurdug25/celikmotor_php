@extends('base')

@section('title', 'İptal / İade Talebi Oluştur')
@section('body_class', 'hesabim-page-body')

@section('content')
<div class="container hesabim-container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('hesabim_anasayfa') }}">Hesabım</a></li>
            <li class="breadcrumb-item"><a href="{{ route('siparislerim') }}">Siparişlerim</a></li>
            <li class="breadcrumb-item active">İptal / İade Talebi</li>
        </ol>
    </nav>

    <h1 class="h4 mb-4"><i class="fas fa-undo-alt text-danger me-2"></i>İptal / İade Talebi</h1>

    <div class="hesabim-content-card mb-4">
        <h6 class="text-muted mb-2">Ürün Bilgisi</h6>
        <div class="d-flex align-items-center gap-3 mb-3">
            @if($item->urun->resim ?? null)
                <img src="{{ asset('images/' . $item->urun->resim) }}" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:8px;">
            @endif
            <div>
                <strong>{{ $item->urun->ad ?? 'Ürün' }}</strong>
                <span class="text-muted">x{{ $item->adet }}</span> @if($item->beden)<span class="badge bg-light text-dark">{{ $item->beden }}</span>@endif
                <div class="text-muted small">Satıcı: {{ $satici->name ?? '-' }}</div>
                <div class="text-muted small">Sipariş #{{ $item->siparis->siparis_no ?? '' }}</div>
            </div>
        </div>
    </div>

    <form method="post" action="{{ route('iptal_iade_olustur_post') }}" class="hesabim-content-card">
        @csrf
        <input type="hidden" name="siparis_item_id" value="{{ $item->id }}">

        <div class="mb-4">
            <label class="form-label fw-semibold">Talep Türü</label>
            <div class="d-flex gap-3">
                <label class="form-check">
                    <input type="radio" name="tur" value="IPTAL" class="form-check-input" checked>
                    <span class="form-check-label">İptal (Sipariş henüz kargoya verilmediyse)</span>
                </label>
                <label class="form-check">
                    <input type="radio" name="tur" value="IADE" class="form-check-input">
                    <span class="form-check-label">İade (Ürün teslim alındı, geri göndermek istiyorum)</span>
                </label>
            </div>
        </div>

        <div class="mb-4 iptal-sebepler">
            <label class="form-label fw-semibold">İptal sebebi (birden fazla işaretleyebilirsiniz)</label>
            <div class="row g-2">
                @foreach($iptal_sebepleri as $key => $label)
                <div class="col-12 col-md-6">
                    <label class="form-check">
                        <input type="checkbox" name="sebepler_iptal[]" value="{{ $key }}" class="form-check-input sebepler-iptal">
                        <span class="form-check-label">{{ $label }}</span>
                    </label>
                </div>
                @endforeach
            </div>
        </div>

        <div class="mb-4 iade-sebepler d-none">
            <label class="form-label fw-semibold">İade sebebi (birden fazla işaretleyebilirsiniz)</label>
            <div class="row g-2">
                @foreach($iade_sebepleri as $key => $label)
                <div class="col-12 col-md-6">
                    <label class="form-check">
                        <input type="checkbox" name="sebepler_iade[]" value="{{ $key }}" class="form-check-input sebepler-iade">
                        <span class="form-check-label">{{ $label }}</span>
                    </label>
                </div>
                @endforeach
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Ek açıklama (isteğe bağlı)</label>
            <textarea name="aciklama" class="form-control" rows="4" placeholder="Detaylı açıklama yazabilirsiniz..." maxlength="2000">{{ old('aciklama') }}</textarea>
            @error('aciklama')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-danger"><i class="fas fa-paper-plane me-1"></i>Talebi Gönder</button>
            <a href="{{ route('siparislerim') }}" class="btn btn-outline-secondary">İptal</a>
        </div>
    </form>
</div>

@push('extra_js')
<script>
document.querySelectorAll('input[name="tur"]').forEach(function(r) {
    r.addEventListener('change', function() {
        var iptal = document.querySelector('.iptal-sebepler');
        var iade = document.querySelector('.iade-sebepler');
        if (this.value === 'IPTAL') {
            iptal.classList.remove('d-none');
            iade.classList.add('d-none');
            document.querySelectorAll('.sebepler-iade').forEach(function(cb){ cb.checked = false; });
        } else {
            iptal.classList.add('d-none');
            iade.classList.remove('d-none');
            document.querySelectorAll('.sebepler-iptal').forEach(function(cb){ cb.checked = false; });
        }
    });
});
</script>
@endpush
@endsection
