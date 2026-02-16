@extends('admin.layout')

@section('title', 'Kullanıcı Adresleri')

@section('content')
<h2 class="mb-4">Kullanıcı Adresleri</h2>
<div class="table-responsive">
    <table class="table table-striped">
        <thead><tr><th>ID</th><th>Kullanıcı</th><th>Başlık</th><th>Ad Soyad</th><th>İl/İlçe</th><th>Varsayılan</th></tr></thead>
        <tbody>
            @foreach($adresler as $a)
            <tr>
                <td>{{ $a->id }}</td>
                <td>{{ e($a->user->username ?? '-') }}</td>
                <td>{{ e($a->baslik) }}</td>
                <td>{{ e($a->ad_soyad) }}</td>
                <td>{{ e($a->il) }} / {{ e($a->ilce) }}</td>
                <td>{{ $a->varsayilan ? 'Evet' : 'Hayır' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $adresler->links() }}
@endsection
