@extends('base')

@section('title', $koleksiyon->ad ?? 'Koleksiyon')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">{{ $koleksiyon->ad ?? 'Koleksiyon' }}</h1>
    <div class="row g-4">
        @forelse($urunler as $urun)
        <div class="col-6 col-md-4 col-lg-3">@include('urunler._product_card', ['urun' => $urun])</div>
        @empty
        <p class="text-muted">Bu koleksiyonda ürün bulunamadı.</p>
        @endforelse
    </div>
    @if(method_exists($urunler ?? null, 'links')){{ $urunler->links() }}@endif
</div>
@endsection
