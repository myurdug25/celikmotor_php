@extends('base')

@section('title', 'Sipariş #' . e($siparis->siparis_no ?? ''))

@section('content')
<div class="container satici-page-wrap">
    <div class="satici-page-header">
        <h1 class="satici-page-title"><i class="fas fa-receipt text-danger me-2"></i>Sipariş #{{ e($siparis->siparis_no ?? '') }}</h1>
        <p class="satici-page-subtitle">Müşteri: {{ e($siparis->ad ?? '') }} {{ e($siparis->soyad ?? '') }} · {{ e($siparis->email ?? '') }} · {{ e($siparis->telefon ?? '') }}</p>
        <p class="satici-page-subtitle mb-0">Adres: {{ e($siparis->adres ?? '') }}, {{ e($siparis->sehir ?? '') }}</p>
    </div>

    @if($siparis->durum === 'IPTAL_BEKLEMEDE')
    <div class="satici-card mb-4">
        <div class="satici-card-body">
            <div class="alert alert-warning mb-3 d-flex align-items-center"><i class="fas fa-exclamation-triangle me-2"></i>İptal talebi bekleniyor.</div>
            <form method="post" class="d-inline-flex gap-2">
                @csrf
                <button type="submit" name="iptal_onayla" value="1" class="satici-btn-primary" style="background:linear-gradient(135deg,#dc2626,#b91c1c);"><i class="fas fa-check"></i> İptal Onayla</button>
                <button type="submit" name="iptal_reddet" value="1" class="satici-btn-outline"><i class="fas fa-times"></i> İptal Reddet</button>
            </form>
        </div>
    </div>
    @else
    <form method="post">
        @csrf
        <div class="satici-card mb-4">
            <div class="satici-card-header"><i class="fas fa-truck me-2"></i>Kargo Bilgisi</div>
            <div class="satici-card-body">
                <div class="satici-form-group">
                    <label class="satici-form-label">Kargo Takip No</label>
                    <input type="text" name="kargo_takip_no" class="satici-form-control" value="{{ e($siparis->kargo_takip_no ?? '') }}" maxlength="100" placeholder="Takip numarası girin">
                </div>
            </div>
        </div>
        <div class="satici-card mb-4">
            <div class="satici-card-header"><i class="fas fa-box me-2"></i>Ürün Kalemleri</div>
            <div class="satici-card-body">
                <div class="table-responsive">
                    <table class="satici-table">
                        <thead>
                            <tr><th>Ürün</th><th>Adet</th><th>Birim</th><th>Toplam</th><th>Durum</th><th>Not</th></tr>
                        </thead>
                        <tbody>
                            @foreach($benim_kalemler ?? [] as $item)
                            <tr>
                                <td>{{ e(\Illuminate\Support\Str::limit($item->urun->ad ?? '-', 30)) }}</td>
                                <td>{{ $item->adet }}</td>
                                <td>₺{{ number_format($item->birim_fiyat ?? 0, 2, ',', '.') }}</td>
                                <td><strong>₺{{ number_format($item->toplam_fiyat ?? 0, 2, ',', '.') }}</strong></td>
                                <td><select name="durum_{{ $item->id }}" class="satici-form-control" style="min-width:120px;">@foreach($durum_choices ?? [] as $k=>$v)<option value="{{ $k }}" {{ ($item->satici_durum ?? 'BEKLEMEDE') === $k ? 'selected' : '' }}>{{ e($v) }}</option>@endforeach</select></td>
                                <td><input type="text" name="not_{{ $item->id }}" class="satici-form-control" value="{{ e($item->satici_not ?? '') }}" maxlength="200" placeholder="Not"></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="satici-form-actions mt-3">
                    <button type="submit" class="satici-btn-primary"><i class="fas fa-save"></i> Kaydet</button>
                    <a href="{{ route('satici_siparisler') }}" class="satici-btn-outline"><i class="fas fa-arrow-left"></i> Geri</a>
                </div>
            </div>
        </div>
    </form>
    @endif
</div>
@endsection
