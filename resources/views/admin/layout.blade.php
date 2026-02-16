<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.index') }}">Admin Panel</a>
            <div class="navbar-nav ms-auto">
                @auth
                @php $profil = \App\Models\KullaniciProfil::where('user_id', auth()->id())->first(); @endphp
                @if(($profil->rol ?? '') === 'SATICI' || ($profil->rol ?? '') === 'ADMIN')
                <a class="nav-link" href="{{ route('satici_paneli') }}" target="_blank"><i class="fas fa-store me-1"></i>Satıcı Paneli</a>
                @endif
                @endauth
                <a class="nav-link" href="{{ route('home') }}" target="_blank"><i class="fas fa-external-link-alt me-1"></i>Site</a>
                <a class="nav-link" href="{{ route('kullanici_cikis') }}"><i class="fas fa-sign-out-alt me-1"></i>Çıkış</a>
            </div>
        </div>
    </nav>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-2">
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.index') }}" class="list-group-item list-group-item-action bg-light"><i class="fas fa-tachometer-alt me-2"></i><strong>Dashboard</strong></a>

                    <div class="list-group-item bg-light text-uppercase small text-muted fw-bold mt-3 px-3">İçerik Yönetimi</div>
                    <a href="{{ route('admin.kategori.index') }}" class="list-group-item list-group-item-action">Kategoriler</a>
                    <a href="{{ route('admin.alt-kategori.index') }}" class="list-group-item list-group-item-action">Alt Kategoriler</a>
                    <a href="{{ route('admin.marka.index') }}" class="list-group-item list-group-item-action">Markalar</a>
                    <a href="{{ route('admin.urun.index') }}" class="list-group-item list-group-item-action">Ürünler</a>
                    <a href="{{ route('admin.koleksiyon.index') }}" class="list-group-item list-group-item-action">Koleksiyonlar</a>
                    <a href="{{ route('admin.banner.index') }}" class="list-group-item list-group-item-action">Bannerlar</a>

                    <div class="list-group-item bg-light text-uppercase small text-muted fw-bold mt-3 px-3">Satış</div>
                    <a href="{{ route('admin.siparis.index') }}" class="list-group-item list-group-item-action">Siparişler</a>
                    <a href="{{ route('admin.sepet.index') }}" class="list-group-item list-group-item-action">Sepetler</a>
                    <div class="list-group-item bg-light text-uppercase small text-muted fw-bold mt-3 px-3">Kullanıcılar</div>
                    <a href="{{ route('admin.kullanici.index') }}" class="list-group-item list-group-item-action">Kullanıcılar</a>
                    <a href="{{ route('admin.satici-basvuru.index') }}" class="list-group-item list-group-item-action">Satıcı Başvuruları</a>
                    <a href="{{ route('admin.kullanici-adres.index') }}" class="list-group-item list-group-item-action">Kullanıcı Adresleri</a>
                    <a href="{{ route('admin.kayitli-kart.index') }}" class="list-group-item list-group-item-action">Kayıtlı Kartlar</a>

                    <div class="list-group-item bg-light text-uppercase small text-muted fw-bold mt-3 px-3">Etkileşim</div>
                    <a href="{{ route('admin.yorum.index') }}" class="list-group-item list-group-item-action">Yorumlar</a>
                    <a href="{{ route('admin.favori.index') }}" class="list-group-item list-group-item-action">Favoriler</a>
                    <a href="{{ route('admin.urun-hata-bildirimi.index') }}" class="list-group-item list-group-item-action">Ürün Hata Bildirimleri</a>

                    <div class="list-group-item bg-light text-uppercase small text-muted fw-bold mt-3 px-3">Finans & Logistik</div>
                    <a href="{{ route('admin.kargo.index') }}" class="list-group-item list-group-item-action">Kargo</a>
                    <a href="{{ route('admin.odeme.index') }}" class="list-group-item list-group-item-action">Ödeme Seçenekleri</a>
                    <a href="{{ route('admin.banka.index') }}" class="list-group-item list-group-item-action">Bankalar</a>
                    <a href="{{ route('admin.satici-taksit-ayari.index') }}" class="list-group-item list-group-item-action">Satıcı Taksit Ayarları</a>

                    <div class="list-group-item bg-light text-uppercase small text-muted fw-bold mt-3 px-3">Diğer</div>
                    <a href="{{ route('admin.gecmis-urun.index') }}" class="list-group-item list-group-item-action">Geçmiş Ürünler</a>

                    <div class="list-group-item bg-light text-uppercase small text-muted fw-bold mt-3 px-3">Sistem Ayarları</div>
                    <a href="{{ route('admin.site-ayari.edit') }}" class="list-group-item list-group-item-action">Site Ayarları</a>
                </div>
            </div>
            <div class="col-md-10">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                @if($errors->any())
                <div class="alert alert-warning alert-dismissible fade show">
                    <strong>Lütfen düzeltin:</strong>
                    <ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
