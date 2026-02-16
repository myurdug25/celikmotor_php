@extends('base')

@section('title', 'Arama: ' . ($arama ?: '...'))

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Arama: {{ $arama ?: '(boş)' }}</h1>
    <div class="row g-4">
        @forelse($urunler as $urun)
        <div class="col-6 col-md-4 col-lg-3">@include('urunler._product_card', ['urun' => $urun])</div>
        @empty
        <p class="text-muted">Sonuç bulunamadı.</p>
        @endforelse
    </div>
    @if(isset($urunler) && method_exists($urunler, 'links')){{ $urunler->links() }}@endif
</div>
@endsection
