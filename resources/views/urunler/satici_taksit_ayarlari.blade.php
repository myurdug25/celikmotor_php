@extends('base')

@section('title', $title ?? 'Taksit Ayarları')

@section('content')
<div class="container satici-page-wrap">
    <div class="satici-page-header">
        <h1 class="satici-page-title"><i class="fas fa-credit-card text-danger me-2"></i>Taksit Ayarları</h1>
        <p class="satici-page-subtitle">Banka bazlı taksit seçeneklerinizi yönetin.</p>
    </div>
    <form method="post" class="satici-card mb-4">
        @csrf
        <div class="satici-card-header"><i class="fas fa-plus me-2"></i>Yeni Taksit Seçeneği Ekle</div>
        <div class="satici-card-body">
            <div class="satici-form-row">
                <div class="satici-form-group">
                    <label class="satici-form-label">Banka</label>
                    <select name="banka_id" class="satici-form-control" required>
                        <option value="">Seçiniz</option>
                        @foreach($bankalar as $b)
                        <option value="{{ $b->id }}">{{ e($b->ad) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="satici-form-group">
                    <label class="satici-form-label">Taksit (1-24)</label>
                    <input type="number" name="taksit_sayisi" class="satici-form-control" min="1" max="24" required placeholder="6">
                </div>
                <div class="satici-form-group">
                    <label class="satici-form-label">Faiz %</label>
                    <input type="text" name="faiz_orani" class="satici-form-control" value="0" placeholder="0">
                </div>
                <div class="satici-form-group d-flex align-items-end">
                    <button type="submit" class="satici-btn-primary"><i class="fas fa-plus"></i> Ekle</button>
                </div>
            </div>
        </div>
    </form>
    <div class="satici-card">
        <div class="satici-card-header"><i class="fas fa-list me-2"></i>Mevcut Ayarlar</div>
        <div class="satici-card-body">
            @if($ayarlar->isEmpty())
            <div class="satici-empty-state">
                <div class="icon"><i class="fas fa-credit-card"></i></div>
                <p class="mb-0">Henüz taksit ayarı eklenmedi.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="satici-table">
                    <thead>
                        <tr><th>Banka</th><th>Taksit</th><th>Faiz</th><th style="width:100px;"></th></tr>
                    </thead>
                    <tbody>
                        @foreach($ayarlar as $a)
                        <tr>
                            <td>{{ e($a->banka->ad ?? '-') }}</td>
                            <td><strong>{{ $a->taksit_sayisi }}x</strong></td>
                            <td>%{{ number_format($a->faiz_orani ?? 0, 1) }}</td>
                            <td><form method="post" action="{{ route('satici_taksit_ayari_sil', $a->id) }}" class="d-inline" onsubmit="return confirm('Bu taksit seçeneğini kaldırmak istiyor musunuz?')">@csrf<button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
