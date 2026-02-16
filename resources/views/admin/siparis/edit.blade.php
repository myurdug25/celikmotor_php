@extends('admin.layout')

@section('title', 'Sipariş Düzenle')

@section('content')
<h2 class="mb-4">Sipariş Düzenle: {{ $siparis->siparis_no }}</h2>
<form method="post" action="{{ route('admin.siparis.update', $siparis->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Durum</label>
        <select name="durum" class="form-select" required>
            @foreach(\App\Models\Siparis::DURUM as $k => $v)
            <option value="{{ $k }}" {{ old('durum', $siparis->durum) == $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Kargo Takip No</label>
        <input type="text" name="kargo_takip_no" class="form-control" value="{{ old('kargo_takip_no', $siparis->kargo_takip_no) }}">
    </div>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.siparis.show', $siparis->id) }}" class="btn btn-secondary">İptal</a>
</form>
@endsection
