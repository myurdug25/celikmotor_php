@extends('urunler.hesabim.layout')

@section('title', 'Kayıtlı Kartlar')

@section('hesabim_content')
<h2 class="mb-4">Kayıtlı Kartlarım</h2>
<a href="{{ route('hesabim_kart_ekle') }}" class="btn btn-primary mb-3">Yeni Kart</a>
@if($kartlar->isEmpty())
<p class="text-muted">Henüz kart eklenmemiş.</p>
@else
<div class="list-group">
    @foreach($kartlar as $k)
    <div class="list-group-item d-flex justify-content-between align-items-center">
        <div>****{{ e($k->son_dort) }} - {{ e($k->kart_adi) }} @if($k->varsayilan)<span class="badge bg-primary">Varsayılan</span>@endif</div>
        <form method="post" action="{{ route('hesabim_kart_sil', $k->id) }}" class="d-inline" onsubmit="return confirm('Silinsin mi?')">@csrf<button type="submit" class="btn btn-sm btn-outline-danger">Sil</button></form>
    </div>
    @endforeach
</div>
@endif
@endsection
