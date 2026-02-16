@extends('admin.layout')

@section('title', 'Satıcı Başvuru Detay')

@section('content')
<h2 class="mb-4">Satıcı Başvuru: {{ $basvuru->user->username ?? $basvuru->id }}</h2>
<div class="card mb-3">
    <div class="card-body">
        <p><strong>Kullanıcı:</strong> <a href="{{ route('admin.kullanici.edit', $basvuru->user_id) }}">{{ $basvuru->user->name ?? '-' }} ({{ $basvuru->user->username ?? '-' }})</a></p>
        <p><strong>E-posta:</strong> {{ $basvuru->user->email ?? '-' }}</p>
        <p><strong>Durum:</strong> {{ \App\Models\SaticiBasvuru::DURUM[$basvuru->durum] ?? $basvuru->durum }}</p>
        <p><strong>Açıklama:</strong><br>{{ $basvuru->aciklama ?? '-' }}</p>
        <p><strong>Admin Notu:</strong><br>{{ $basvuru->admin_notu ?? '-' }}</p>
        <p><strong>Başvuru Tarihi:</strong> {{ $basvuru->created_at->format('d.m.Y H:i') }}</p>
    </div>
</div>
<form method="post" action="{{ route('admin.satici-basvuru.update', $basvuru->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Durum</label>
        <select name="durum" class="form-select" required>
            @foreach(\App\Models\SaticiBasvuru::DURUM as $k => $v)
            <option value="{{ $k }}" {{ old('durum', $basvuru->durum) == $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Admin Notu</label>
        <textarea name="admin_notu" class="form-control" rows="2">{{ old('admin_notu', $basvuru->admin_notu) }}</textarea>
    </div>
    <p class="small text-muted">Onaylandı seçilirse kullanıcı otomatik olarak satıcı rolüne alınacaktır.</p>
    <button type="submit" class="btn btn-primary">Kaydet</button>
    <a href="{{ route('admin.satici-basvuru.index') }}" class="btn btn-secondary">Listeye Dön</a>
</form>
@endsection
