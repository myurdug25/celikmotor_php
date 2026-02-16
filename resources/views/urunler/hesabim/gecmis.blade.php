@extends('urunler.hesabim.layout')

@section('title', 'Geçmiş')

@section('hesabim_content')
<h2 class="mb-4">Önceden Gezdiklerim</h2>
@if($gecmis->isEmpty())
<p class="text-muted">Henüz gezilen ürün yok.</p>
@else
<div class="row g-3">
    @foreach($gecmis as $g)
    <div class="col-md-4">
        <a href="{{ route('urun_detay', $g->urun->slug ?? '#') }}" class="text-decoration-none text-dark">
            <div class="card h-100">
                @if($g->urun->resim ?? null)
                <img src="{{ asset('images/' . $g->urun->resim) }}" class="card-img-top" alt="" style="height:120px;object-fit:cover">
                @endif
                <div class="card-body">
                    <p class="card-text">{{ e(\Illuminate\Support\Str::limit($g->urun->ad ?? '-', 50)) }}</p>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>
@endif
@endsection
