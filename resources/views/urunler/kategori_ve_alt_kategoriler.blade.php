@extends('base')

@section('title', 'Tüm Kategoriler')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Tüm Kategoriler</h1>
    @foreach($kategoriler as $k)
    <div class="mb-4">
        <h5><a href="{{ route('kategori_detay', $k->slug) }}">{{ $k->ad }}</a></h5>
        @if($k->altKategorileri->isNotEmpty())
        <ul class="list-unstyled ms-3">
            @foreach($k->altKategorileri as $alt)
            <li><a href="{{ route('urun_listesi') }}?alt_kategori={{ $alt->slug }}">{{ $alt->ad }}</a></li>
            @endforeach
        </ul>
        @endif
    </div>
    @endforeach
</div>
@endsection
