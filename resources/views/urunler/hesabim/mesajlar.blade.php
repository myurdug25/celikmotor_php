@extends('urunler.hesabim.layout')

@section('title', 'Mesajlar')

@section('hesabim_content')
<h2 class="mb-4">Satıcı Mesajlarım</h2>
@if($mesajlar->isEmpty())
<p class="text-muted">Henüz mesaj yok.</p>
@else
<div class="list-group">
    @foreach($mesajlar as $m)
    <div class="list-group-item {{ !$m->okundu ? 'fw-bold' : '' }}">
        <div class="d-flex justify-content-between">
            <span>{{ e($m->baslik) }}</span>
            @if(!$m->okundu)
            <form method="post" action="{{ route('hesabim_mesaj_okundu', $m->id) }}" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-outline-secondary">Okundu</button></form>
            @endif
        </div>
        <p class="mb-0 mt-2 small text-muted">{{ \Illuminate\Support\Str::limit(e($m->mesaj), 200) }}</p>
    </div>
    @endforeach
</div>
@endif
@endsection
