@extends('urunler.hesabim.layout')

@section('title', 'Kuponlar')

@section('hesabim_content')
<h2 class="mb-4">İndirim Kuponlarım</h2>
<h5>Kullanılabilir</h5>
@if($kullanilabilir->isEmpty())
<p class="text-muted">Şu an kullanılabilir kupon yok.</p>
@else
<ul class="list-group mb-4">
    @foreach($kullanilabilir as $k)
    <li class="list-group-item"><strong>{{ e($k->kod) }}</strong> - {{ $k->indirim_turu === 'YUZDE' ? '%'.$k->indirim_degeri : '₺'.$k->indirim_degeri }} @if($k->minimum_tutar) (min. ₺{{ number_format($k->minimum_tutar, 0) }}) @endif - {{ $k->bitis_tarihi->format('d.m.Y') }}</li>
    @endforeach
</ul>
@endif
<h5>Kullanılmış</h5>
@if($kullanilan->isEmpty())
<p class="text-muted">Kullanılmış kupon yok.</p>
@else
<ul class="list-group">
    @foreach($kullanilan as $k)
    <li class="list-group-item">{{ e($k->kupon->kod ?? '-') }} - Sipariş: {{ $k->siparis->siparis_no ?? '-' }}</li>
    @endforeach
</ul>
@endif
@endsection
