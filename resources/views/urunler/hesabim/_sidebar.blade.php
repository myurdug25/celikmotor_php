<aside class="hesabim-sidebar-modern">
    <div class="hesabim-sidebar-header">
        <h6 class="hesabim-sidebar-name">{{ e(auth()->user()->name ?: auth()->user()->username) }}</h6>
        <small class="hesabim-sidebar-email">{{ e(auth()->user()->email ?: 'E-posta eklenmemiş') }}</small>
    </div>
    <nav class="hesabim-sidebar-nav">
        <a class="hesabim-nav-link {{ request()->routeIs('hesabim_anasayfa') ? 'active' : '' }}" href="{{ route('hesabim_anasayfa') }}"><i class="fas fa-tachometer-alt me-2"></i>Hesap Özeti</a>
        <a class="hesabim-nav-link {{ request()->routeIs('hesabim_bilgilerim*') ? 'active' : '' }}" href="{{ route('hesabim_bilgilerim') }}"><i class="fas fa-user-edit me-2"></i>Bilgilerim</a>
        <a class="hesabim-nav-link {{ request()->routeIs('hesabim_adresler*') ? 'active' : '' }}" href="{{ route('hesabim_adresler') }}"><i class="fas fa-map-marker-alt me-2"></i>Adresler</a>
        <a class="hesabim-nav-link {{ request()->routeIs('hesabim_kartlar*') ? 'active' : '' }}" href="{{ route('hesabim_kartlar') }}"><i class="fas fa-credit-card me-2"></i>Kayıtlı Kartlar</a>
        <a class="hesabim-nav-link {{ request()->routeIs('hesabim_eposta_degistir') ? 'active' : '' }}" href="{{ route('hesabim_eposta_degistir') }}"><i class="fas fa-envelope me-2"></i>E-posta</a>
        <a class="hesabim-nav-link {{ request()->routeIs('hesabim_sifre_degistir') ? 'active' : '' }}" href="{{ route('hesabim_sifre_degistir') }}"><i class="fas fa-lock me-2"></i>Şifre</a>
        <a class="hesabim-nav-link {{ request()->routeIs('hesabim_kvkk') ? 'active' : '' }}" href="{{ route('hesabim_kvkk') }}"><i class="fas fa-shield-alt me-2"></i>KVKK</a>
        <a class="hesabim-nav-link {{ request()->routeIs('hesabim_bildirimler') ? 'active' : '' }}" href="{{ route('hesabim_bildirimler') }}"><i class="fas fa-bell me-2"></i>Bildirimler</a>
        <a class="hesabim-nav-link {{ request()->routeIs('hesabim_gecmis') ? 'active' : '' }}" href="{{ route('hesabim_gecmis') }}"><i class="fas fa-history me-2"></i>Geçmiş</a>
        <a class="hesabim-nav-link {{ request()->routeIs('siparislerim') ? 'active' : '' }}" href="{{ route('siparislerim') }}"><i class="fas fa-shopping-bag me-2"></i>Siparişlerim</a>
        <a class="hesabim-nav-link {{ request()->routeIs('iptal_iade*') ? 'active' : '' }}" href="{{ route('iptal_iade_index') }}"><i class="fas fa-undo-alt me-2"></i>İptal / İade Taleplerim</a>
        <a class="hesabim-nav-link {{ request()->routeIs('hesabim_dil') ? 'active' : '' }}" href="{{ route('hesabim_dil') }}"><i class="fas fa-globe me-2"></i>Dil</a>
    </nav>
</aside>
