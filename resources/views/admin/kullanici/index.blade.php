@extends('admin.layout')

@section('title', 'Kullanıcılar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kullanıcılar</h2>
    <a href="{{ route('admin.kullanici.create') }}" class="btn btn-primary">Yeni Kullanıcı</a>
</div>
<form method="get" class="mb-3 row g-2">
    <div class="col-auto">
        <input type="text" name="ara" class="form-control" placeholder="Kullanıcı adı, e-posta, ad..." value="{{ request('ara') }}">
    </div>
    <div class="col-auto">
        <select name="rol" class="form-select" onchange="this.form.submit()">
            <option value="">Tüm Roller</option>
            @foreach(\App\Models\KullaniciProfil::ROL as $k => $v)
            <option value="{{ $k }}" {{ request('rol') == $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-secondary">Filtrele</button>
    </div>
</form>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Kullanıcı Adı</th><th>Ad</th><th>E-posta</th><th>Rol</th><th>Kayıt</th><th></th></tr></thead>
        <tbody>
            @foreach($kullanicilar as $k)
            <tr>
                <td>{{ $k->id }}</td>
                <td>{{ $k->username }}</td>
                <td>{{ $k->name }}</td>
                <td>{{ $k->email }}</td>
                <td>{{ $k->profil->rol ?? '-' }}</td>
                <td>{{ $k->created_at->format('d.m.Y') }}</td>
                <td>
                    <a href="{{ route('admin.kullanici.edit', $k->id) }}" class="btn btn-sm btn-outline-primary">Düzenle</a>
                    @if($k->id !== auth()->id())
                    <form method="post" action="{{ route('admin.kullanici.destroy', $k->id) }}" class="d-inline" onsubmit="return confirm('Silmek istediğinize emin misiniz?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Sil</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $kullanicilar->withQueryString()->links() }}
@endsection
