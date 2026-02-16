@extends('urunler.hesabim.layout')

@section('title', 'Adresler')

@section('hesabim_content')
<div class="hesabim-page-modern">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="hesabim-page-title mb-0">Adres Bilgilerim</h1>
        <a href="{{ route('hesabim_adres_ekle') }}" class="btn-hesabim-kaydet" style="text-decoration:none;">+ Yeni Adres</a>
    </div>
    @if($adresler->isEmpty())
    <p class="text-muted mb-0">Henüz adres eklenmemiş.</p>
    <a href="{{ route('hesabim_adres_ekle') }}" class="btn btn-outline-secondary mt-3">İlk Adresinizi Ekleyin</a>
    @else
    <div class="hesabim-order-list">
        @foreach($adresler as $a)
        <div class="hesabim-order-item" style="flex-direction:column; align-items:stretch;">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                <strong>{{ e($a->baslik) }}</strong>
                @if($a->varsayilan)<span class="badge bg-danger" style="font-size:0.7rem;">Varsayılan</span>@endif
            </div>
            <p class="mb-2 text-muted small">{{ e($a->ad_soyad) }}, {{ e($a->il) }}/{{ e($a->ilce) }}</p>
            <div class="d-flex gap-2">
                <a href="{{ route('hesabim_adres_duzenle', $a->id) }}" class="btn btn-sm btn-outline-secondary">Düzenle</a>
                <form method="post" action="{{ route('hesabim_adres_sil', $a->id) }}" class="d-inline" onsubmit="return confirm('Bu adresi silmek istiyor musunuz?')">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Sil</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
