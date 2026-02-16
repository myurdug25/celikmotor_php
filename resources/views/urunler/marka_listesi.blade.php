@extends('base')

@section('title', 'Markalar')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Markalar</h1>
    <div class="row g-3">
        @foreach($markalar as $m)
        <div class="col-6 col-md-4 col-lg-2">
            <a href="{{ route('marka_detay', $m->id) }}" class="d-block text-center p-3 border rounded text-dark text-decoration-none">{{ $m->ad }}</a>
        </div>
        @endforeach
    </div>
</div>
@endsection
