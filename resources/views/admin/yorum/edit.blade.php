@extends('admin.layout')

@section('title', 'Yorum Düzenle')

@section('content')
<h2 class="mb-4">Yorum Düzenle</h2>
<div class="card mb-3">
    <div class="card-body">
        <p><strong>Ürün:</strong> <a href="{{ route('urun_detay', $yorum->urun->slug ?? '#') }}">{{ $yorum->urun->ad ?? '-' }}</a></p>
        <p><strong>İsim:</strong> {{ $yorum->isim }}</p>
        <p><strong>E-posta:</strong> {{ $yorum->email }}</p>
        <p><strong>Başlık:</strong> {{ $yorum->baslik }}</p>
        <p><strong>İçerik:</strong> {{ $yorum->icerik }}</p>
        <p><strong>Puan:</strong> {{ $yorum->puan }}/5</p>
    </div>
</div>
<form method="post" action="{{ route('admin.yorum.update', $yorum->id) }}">
    @csrf
    @method('PUT')
    <div class="form-check mb-3">
        <input type="checkbox" name="onaylandi" value="1" class="form-check-input" id="onaylandi" {{ old('onaylandi', $yorum->onaylandi) ? 'checked' : '' }}>
        <label class="form-check-label" for="onaylandi">Onaylı (sitede görünsün)</label>
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.yorum.index') }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
