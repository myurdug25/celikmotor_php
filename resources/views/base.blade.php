<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', optional($site_ayari)->varsayilan_meta_aciklama ?? 'Çelik Motor Aksesuar - Motosiklet ve ATV yedek parçaları, kask, mont, eldiven ve tüm ekipmanlar. Hızlı teslimat, güvenli alışveriş.')">
    <title>@yield('title', optional($site_ayari)->varsayilan_sayfa_baslik ?? 'Çelik Motor Aksesuar - Motosiklet ve ATV Yedek Parçaları')</title>
    @if(optional($site_ayari)->favicon)
        <link rel="icon" href="{{ asset('images/' . $site_ayari->favicon) }}" type="image/png">
    @elseif(optional($site_ayari)->logo)
        <link rel="icon" href="{{ asset('images/' . $site_ayari->logo) }}" type="image/png">
    @else
        <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png" onerror="this.onerror=null; this.href='{{ asset('images/celik-motor-logo.png') }}';">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="@yield('body_class', '')">
    <div class="top-promo-bar-vip">
        <div class="container-fluid d-flex justify-content-end align-items-center py-1">
            <span class="top-promo-text">{{ optional($site_ayari)->promo_metin ?? '1500 TL VE ÜZERİ ÜCRETSİZ KARGO' }}</span>
        </div>
    </div>
    <header class="header-vip fixed-top header-below-promo">
        <div class="header-vip-top">
            <div class="container-fluid header-vip-inner">
                <a href="{{ url('/') }}" class="header-vip-logo text-decoration-none d-flex align-items-center" aria-label="Ana sayfa">
                    @if(optional($site_ayari)->logo)
                        <img src="{{ asset('images/' . $site_ayari->logo) }}?v=3" alt="{{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }}" class="header-logo-img" loading="eager" onerror="this.style.display='none'; this.onerror=null; var s=this.nextElementSibling; if(s) s.classList.remove('d-none');">
                    @else
                        <img src="{{ asset('images/celik-motor-logo.png') }}?v=3" alt="{{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }}" class="header-logo-img" loading="eager" onerror="this.style.display='none'; this.onerror=null; var s=this.nextElementSibling; if(s) s.classList.remove('d-none');">
                    @endif
                    <span class="logo-fallback d-none"><span class="logo-vip">Çelik</span><span class="logo-moto"> Motor</span></span>
                </a>
                <form class="header-vip-search" action="{{ route('arama') }}" method="get" role="search">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ optional($site_ayari)->arama_placeholder ?? 'Ürün veya kategori ara...' }}" aria-label="Site içi arama">
                    <button type="submit" aria-label="Ara"><i class="fas fa-search"></i></button>
                </form>
                <div class="header-vip-actions d-flex align-items-center gap-2 gap-lg-3">
                    <a href="{{ route('sepet') }}" class="header-icon-link" title="Sepetim">
                        <i class="fas fa-bag-shopping"></i>
                        @if($sepet_sayisi ?? 0)<span class="pill-count">{{ $sepet_sayisi }}</span>@endif
                        <span class="label d-none d-md-inline">Sepet</span>
                    </a>
                    @auth
                        <a href="{{ route('hesabim_anasayfa') }}" class="header-icon-link" title="Hesabım">
                            <i class="fas fa-user"></i><span class="label d-none d-md-inline">Hesabım</span>
                        </a>
                        @if(in_array(optional($user_profil)->rol ?? '', ['ADMIN']) || (auth()->user()->is_staff ?? false))
                        <a href="{{ route('admin.index') }}" class="header-icon-link" title="Admin Panel">
                            <i class="fas fa-cog"></i><span class="label d-none d-lg-inline">Admin</span>
                        </a>
                        @endif
                        @if((auth()->user()->is_staff ?? false) || in_array(optional($user_profil)->rol ?? '', ['SATICI', 'ADMIN']))
                        <a href="{{ route('satici_paneli') }}" class="header-icon-link" title="Satıcı Paneli - Ürün ekleme, ciro, satışlar, banka işlemleri">
                            <i class="fas fa-store"></i><span class="label d-none d-lg-inline">Satıcı</span>
                        </a>
                        @endif
                        <a href="{{ route('kullanici_cikis') }}" class="header-icon-link" title="Çıkış yap">
                            <i class="fas fa-right-from-bracket"></i><span class="label d-none d-md-inline">Çıkış</span>
                        </a>
                    @else
                        <a href="{{ route('kullanici_giris') }}" class="header-icon-link" title="Üye Girişi">
                            <i class="fas fa-user"></i><span class="label d-none d-md-inline">Giriş</span>
                        </a>
                    @endauth
                    <a href="{{ route('favoriler') }}" class="header-icon-link" title="Favorilerim">
                        <i class="fas fa-heart"></i>
                        @if($favori_sayisi ?? 0)<span class="pill-count">{{ $favori_sayisi }}</span>@endif
                        <span class="label d-none d-md-inline">Favoriler</span>
                    </a>
                </div>
                <button type="button" class="header-vip-toggle d-lg-none" id="headerMenuToggle" aria-label="Menüyü aç" aria-expanded="false">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
        <nav class="header-vip-menu" id="headerVipMenu" aria-label="Ana menü">
            <div class="container-fluid">
                <ul class="header-vip-menu-list">
                    @foreach($navbar_kategoriler ?? [] as $k)
                        <li><a href="{{ route('urun_listesi') }}?kategori={{ $k->id }}">{{ strtoupper($k->ad) }}</a></li>
                    @endforeach
                    <li><a href="{{ route('indirim_urunleri') }}">İNDİRİMDEKİLER</a></li>
                    <li><a href="{{ route('urun_listesi') }}">TÜM ÜRÜNLER</a></li>
                    <li><a href="{{ route('kategori_listesi_ana') }}">TÜM KATEGORİLER</a></li>
                </ul>
            </div>
        </nav>
    </header>
    <main class="main-content-modern">
        @if(session('success'))
            <div class="global-messages-wrap"><div class="container py-2">
                <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                </div>
            </div></div>
        @endif
        @if(session('error'))
            <div class="global-messages-wrap"><div class="container py-2">
                <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                </div>
            </div></div>
        @endif
        @if($errors->any())
            <div class="global-messages-wrap"><div class="container py-2">
                <div class="alert alert-danger">@foreach($errors->all() as $e){{ $e }}@endforeach</div>
            </div></div>
        @endif
        @yield('content')
    </main>
    <footer class="footer-modern mt-auto">
        <div class="footer-top">
            <div class="container">
                <div class="row footer-top-row g-3 g-md-4">
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 footer-widget-col">
                        <div class="footer-widget">
                            <h5 class="footer-title">{{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }}</h5>
                            <p class="footer-description">{{ optional($site_ayari)->footer_kisa_metin ?? 'Motosiklet ve ATV yedek parça, aksesuar ve ekipman. Güvenilir tedarik, hızlı teslimat.' }}</p>
                            <div class="footer-logo">
                                @if(optional($site_ayari)->logo)
                                    <img src="{{ asset('images/' . $site_ayari->logo) }}" alt="{{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }}" class="footer-logo-img" onerror="this.style.display='none'; var s=this.nextElementSibling; if(s) s.classList.remove('d-none');">
                                @else
                                    <img src="{{ asset('images/celik-motor-logo.png') }}" alt="{{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }}" class="footer-logo-img" onerror="this.style.display='none'; var s=this.nextElementSibling; if(s) s.classList.remove('d-none');">
                                @endif
                                <span class="logo-text-footer d-none">{{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 footer-widget-col">
                        <div class="footer-widget">
                            <h5 class="footer-title">Hızlı Bağlantılar</h5>
                            <ul class="footer-links">
                                <li><a href="{{ route('hakkimizda') }}"><i class="fas fa-chevron-right me-2"></i>Hakkımızda</a></li>
                                <li><a href="{{ route('iletisim') }}"><i class="fas fa-chevron-right me-2"></i>İletişim</a></li>
                                <li><a href="{{ route('teslimat_iade') }}"><i class="fas fa-chevron-right me-2"></i>Teslimat ve İade</a></li>
                                <li><a href="{{ route('satis_sozlesmesi') }}"><i class="fas fa-chevron-right me-2"></i>Mesafeli Satış Sözleşmesi</a></li>
                                <li><a href="{{ route('sss') }}"><i class="fas fa-chevron-right me-2"></i>Sık Sorulan Sorular</a></li>
                                <li><a href="{{ route('gizlilik') }}"><i class="fas fa-chevron-right me-2"></i>Gizlilik Politikası</a></li>
                                <li><a href="{{ route('satici_basvuru') }}"><i class="fas fa-chevron-right me-2"></i>Satıcı Olun</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 footer-widget-col">
                        <div class="footer-widget">
                            <h5 class="footer-title">{{ optional($site_ayari)->footer_kategoriler_baslik ?? 'Kategoriler' }}</h5>
                            <ul class="footer-links">
                                @forelse(($kategoriler ?? collect())->take(5) as $k)
                                    <li><a href="{{ ($k->slug ?? '') ? route('kategori_detay', $k->slug) : route('urun_listesi') }}"><i class="fas fa-chevron-right me-2"></i>{{ $k->ad }}</a></li>
                                @empty
                                    <li><a href="{{ route('urun_listesi') }}"><i class="fas fa-chevron-right me-2"></i>Motosiklet Parçaları</a></li>
                                    <li><a href="{{ route('urun_listesi') }}"><i class="fas fa-chevron-right me-2"></i>ATV/Quad Parçaları</a></li>
                                    <li><a href="{{ route('urun_listesi') }}"><i class="fas fa-chevron-right me-2"></i>Aksesuarlar</a></li>
                                    <li><a href="{{ route('urun_listesi') }}"><i class="fas fa-chevron-right me-2"></i>Elektrikli Motosiklet</a></li>
                                @endforelse
                                <li><a href="{{ route('kategori_listesi_ana') }}"><i class="fas fa-chevron-right me-2"></i>Tüm Kategoriler</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 footer-widget-col">
                        <div class="footer-widget">
                            <h5 class="footer-title">Bize Ulaşın</h5>
                            <ul class="footer-contact">
                                @if(optional($site_ayari)->telefon)
                                    <li><i class="fas fa-phone-alt me-2"></i><a href="tel:{{ preg_replace('/\s+/', '', optional($site_ayari)->telefon) }}">{{ $site_ayari->telefon }}</a></li>
                                @endif
                                @if(optional($site_ayari)->email)
                                    <li><i class="fas fa-envelope me-2"></i><a href="mailto:{{ optional($site_ayari)->email }}">{{ $site_ayari->email }}</a></li>
                                @endif
                                @if(optional($site_ayari)->adres)
                                    <li><i class="fas fa-map-marker-alt me-2"></i>{{ $site_ayari->adres }}</li>
                                @endif
                                <li><i class="fas fa-paper-plane me-2"></i><a href="{{ route('iletisim') }}">İletişim Formu</a></li>
                            </ul>
                            <div class="social-icons-modern">
                                <p class="mb-2"><strong>Bizi Takip Edin</strong></p>
                                @if(optional($site_ayari)->facebook_url)<a href="{{ $site_ayari->facebook_url }}" target="_blank" rel="noopener" class="social-icon facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                                @if(optional($site_ayari)->instagram_url)<a href="{{ $site_ayari->instagram_url }}" target="_blank" rel="noopener" class="social-icon instagram" title="Instagram"><i class="fab fa-instagram"></i></a>@endif
                                @if(optional($site_ayari)->twitter_url)<a href="{{ $site_ayari->twitter_url }}" target="_blank" rel="noopener" class="social-icon twitter" title="Twitter"><i class="fab fa-twitter"></i></a>@endif
                                @if(optional($site_ayari)->youtube_url)<a href="{{ $site_ayari->youtube_url }}" target="_blank" rel="noopener" class="social-icon youtube" title="YouTube"><i class="fab fa-youtube"></i></a>@endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; {{ date('Y') }} {{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }}. {{ optional($site_ayari)->copyright_metin ?? 'Tüm hakları saklıdır.' }}</p>
                    </div>
                    <div class="col-md-6">
                        <div class="footer-payment-izyco payment-icons d-flex align-items-center justify-content-center justify-content-md-end flex-wrap gap-2 gap-md-3">
                            <span class="payment-icon" title="Visa"><i class="fab fa-cc-visa"></i></span>
                            <span class="payment-icon" title="Mastercard"><i class="fab fa-cc-mastercard"></i></span>
                            <span class="payment-icon" title="PayPal"><i class="fab fa-cc-paypal"></i></span>
                            <span class="payment-icon" title="American Express"><i class="fab fa-cc-amex"></i></span>
                            <span class="payment-icon" title="Troy"><i class="fas fa-credit-card"></i></span>
                            <a href="https://www.iyzico.com" target="_blank" rel="noopener" class="payment-icon footer-izyco-link" title="Iyzico - Güvenli Ödeme">
                                <img src="{{ asset('images/iyzico.png') }}" alt="Iyzico" loading="lazy" class="footer-izyco-logo" onerror="this.parentElement.innerHTML='<i class=\'fas fa-shield-alt\'></i>'">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <button type="button" class="btn-scroll-top" id="btnScrollTop" aria-label="Yukarı çık" title="Yukarı çık"><i class="fas fa-chevron-up"></i></button>

    <div class="chatbot-widget" id="chatbotWidget" data-chatbot-url="{{ route('chatbot_api') }}">
        <div class="chatbot-panel" id="chatbotPanel" aria-hidden="true">
            <div class="chatbot-header">
                <i class="fas fa-robot"></i>
                <span>{{ optional($site_ayari)->chatbot_baslik ?? 'Çelik Motor Aksesuar Yardım' }}</span>
            </div>
            <div class="chatbot-messages" id="chatbotMessages">
                <div class="chatbot-msg bot">{{ optional($site_ayari)->chatbot_ilk_mesaj ?? 'Merhaba! Ürünler, iade, kargo, satıcı veya iletişim hakkında sorabilirsiniz.' }}</div>
            </div>
            <form class="chatbot-form" id="chatbotForm">
                @csrf
                <input type="text" id="chatbotInput" placeholder="{{ optional($site_ayari)->chatbot_placeholder ?? 'Mesajınızı yazın...' }}" autocomplete="off" maxlength="500" aria-label="Chat mesajı">
                <button type="submit" id="chatbotSend" aria-label="Gönder"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
        <button type="button" class="chatbot-toggle" id="chatbotToggle" aria-label="Yardım chatbotunu aç"><i class="fas fa-comments"></i></button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script>
    (function(){
    var w=document.getElementById('chatbotWidget'),p=document.getElementById('chatbotPanel'),t=document.getElementById('chatbotToggle'),f=document.getElementById('chatbotForm'),i=document.getElementById('chatbotInput'),m=document.getElementById('chatbotMessages'),s=document.getElementById('chatbotSend');
    if(!w||!p||!t)return;
    var api=w.getAttribute('data-chatbot-url')||'/urunler/api/chatbot';
    var baseUrl='{{ rtrim(url("/"), "/") }}';
    var faq=[
        {k:['merhaba','selam','hey','hi','günaydın','iyi günler'],r:'Merhaba! Çelik Motor Aksesuar yardım botu. Ürünler, iade, kargo, satıcı veya iletişim hakkında sorabilirsiniz.',l:null,lt:null},
        {k:['ürün','urun','katalog','fiyat','liste','kategori','marka','ara','ne var'],r:'Tüm ürünlerimizi ürünler sayfasından inceleyebilir veya arama yapabilirsiniz.',l:baseUrl+'/urunler/',lt:'Ürünlere git'},
        {k:['iade','iptal','değişim','degisim','cayma','geri ver','iade süresi','iade nasıl'],r:'İade ve değişim koşullarımız Teslimat ve İade sayfasında. Teslim tarihinden itibaren 14 gün içinde iade yapabilirsiniz.',l:baseUrl+'/teslimat-iade/',lt:'Teslimat ve İade'},
        {k:['kargo','teslimat','ne zaman','süre','sure','gönderi','gonderi','kargo ücreti','ücretsiz kargo'],r:'Siparişler 1-3 iş günü içinde kargoya verilir. 1500 TL ve üzeri siparişlerde ücretsiz kargo.',l:baseUrl+'/teslimat-iade/',lt:'Detay'},
        {k:['iletişim','iletisim','destek','yardım','yardim','telefon','mail','e-posta','nasıl ulaşırım'],r:'İletişim sayfamızdan bize ulaşabilirsiniz.',l:baseUrl+'/iletisim/',lt:'İletişim'},
        {k:['sipariş','siparis','takip','nerede','siparişim nerede'],r:'Siparişlerinizi Hesabım > Siparişlerim sayfasından takip edebilirsiniz. Giriş yapmanız gerekir.',l:baseUrl+'/urunler/giris/',lt:'Giriş yap'},
        {k:['giriş','giris','kayıt','kayit','şifre','sifre','üye','uye','kayıt ol'],r:'Üye girişi veya yeni kayıt için giriş sayfasını kullanın.',l:baseUrl+'/urunler/giris/',lt:'Giriş / Üye ol'},
        {k:['sss','sık sorulan','sik sorulan','soru','nasıl','nasil','nedir'],r:'SSS sayfamızda sık sorulan soruların cevapları var.',l:baseUrl+'/sss/',lt:'SSS'},
        {k:['satıcı','satici','satış','satis','bayi','satıcı olmak'],r:'Satıcı olmak için başvuru yapabilirsiniz. Detay için iletişim sayfamızdan bize ulaşın.',l:baseUrl+'/iletisim/',lt:'İletişim'},
        {k:['ödeme','odeme','kredi kartı','taksit','kapıda ödeme'],r:'Kredi kartı, banka kartı ve kapıda ödeme seçenekleri mevcuttur. Taksit imkanı satıcıya göre değişir.',l:null,lt:null},
        {k:['beden','numara','numara nedir'],r:'Ürün sayfalarında beden seçenekleri gösterilir. Beden tablosu ürün açıklamasında yer alır.',l:null,lt:null},
        {k:['stok','stokta var mı','stokta var mi'],r:'Stok durumu her ürün sayfasında gösterilir. Stokta olmayan ürünler siparişe eklenemez.',l:null,lt:null},
        {k:['favori','favoriler'],r:'Beğendiğiniz ürünleri favorilere ekleyebilirsiniz. Giriş yapmanız gerekir.',l:baseUrl+'/urunler/giris/',lt:'Giriş'},
        {k:['sepet','sepete ekle'],r:'Ürün sayfasından sepete ekle butonuyla ürün ekleyebilirsiniz.',l:baseUrl+'/urunler/',lt:'Ürünler'},
        {k:['indirim','kampanya','indirimde'],r:'İndirimli ürünlerimizi inceleyebilirsiniz.',l:baseUrl+'/urunler/indirimdekiler/',lt:'İndirimdekiler'},
        {k:['hakkımızda','hakkimizda','kimiz'],r:'Hakkımızda sayfamızda bizi tanıyabilirsiniz.',l:baseUrl+'/hakkimizda/',lt:'Hakkımızda'},
        {k:['gizlilik','kvkk','kişisel veri'],r:'Gizlilik politikamız Gizlilik sayfasında.',l:baseUrl+'/gizlilik/',lt:'Gizlilik'},
        {k:['şikayet','sikayet','memnun değil'],r:'Memnuniyetsizliğinizi iletişim sayfamızdan iletebilirsiniz. En kısa sürede dönüş yapacağız.',l:baseUrl+'/iletisim/',lt:'İletişim'},
        {k:['adres','adres değişikliği'],r:'Teslimat adresinizi sipariş oluşturma sayfasında girebilirsiniz. Kayıtlı adresler Hesabım > Adresler\'den yönetilir.',l:null,lt:null},
        {k:['güvenli','guvenli','güvenlik'],r:'Ödeme bilgileri güvenli altyapılar üzerinden işlenir. KVKK kapsamında kişisel verileriniz korunur.',l:null,lt:null}
    ];
    function open(){p.classList.add('open');p.setAttribute('aria-hidden','false');t.setAttribute('aria-label','Yardım chatbotunu kapat');if(i)i.focus();}
    function close(){p.classList.remove('open');p.setAttribute('aria-hidden','true');t.setAttribute('aria-label','Yardım chatbotunu aç');}
    t.addEventListener('click',function(){p.classList.contains('open')?close():open();});
    function addMsg(txt,user){var d=document.createElement('div');d.className='chatbot-msg '+(user?'user':'bot');
    if(user)d.textContent=txt;else{if(typeof txt==='object'&&txt.reply){d.innerHTML=(txt.reply||'').replace(/\n/g,'<br>');if(txt.link&&txt.link_text){var a=document.createElement('a');a.href=txt.link;a.target='_blank';a.rel='noopener';a.className='ms-1';a.textContent=txt.link_text;d.appendChild(document.createElement('br'));d.appendChild(a);}}else d.innerHTML=(txt||'').toString().replace(/\n/g,'<br>');}
    m.appendChild(d);m.scrollTop=m.scrollHeight;}
    function localFaq(msg){var t=msg.toLowerCase();for(var j=0;j<faq.length;j++){for(var k=0;k<faq[j].k.length;k++){if(t.indexOf(faq[j].k[k])!==-1)return{reply:faq[j].r,link:faq[j].l,link_text:faq[j].lt};}}return null;}
    function sendChat(txt){
    var token=document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')||document.querySelector('[name="_token"]')?.value||'';
    fetch(api,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':token,'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:JSON.stringify({message:txt}),credentials:'same-origin'})
    .then(function(r){if(!r.ok)throw new Error(r.status);return r.text();})
    .then(function(text){try{var d=JSON.parse(text);addMsg(d);}catch(e){var lf=localFaq(txt);addMsg(lf||{reply:'Anlamadım. Ürünler, iade, kargo veya iletişim hakkında sorabilirsiniz.',link:null,link_text:null});}})
    .catch(function(){var lf=localFaq(txt);addMsg(lf||{reply:'Bağlantı kurulamadı. Ürünler, iade ve kargo hakkında: Teslimat ve İade sayfamıza bakabilirsiniz.',link:baseUrl+'/teslimat-iade/',link_text:'Teslimat ve İade'});})
    .finally(function(){if(s)s.disabled=false;if(i)i.focus();});}
    f&&f.addEventListener('submit',function(e){e.preventDefault();var txt=(i&&i.value||'').trim();if(!txt)return;addMsg(txt,true);if(i)i.value='';if(s)s.disabled=true;sendChat(txt);});
    })();
    </script>
    <script>
    (function(){
    var b=document.getElementById('headerMenuToggle'),m=document.getElementById('headerVipMenu');
    if(b&&m){
        function toggleMenu(){var o=m.classList.toggle('open');var ic=b.querySelector('i');if(ic){ic.classList.toggle('fa-bars',!o);ic.classList.toggle('fa-times',o);}b.setAttribute('aria-expanded',o?'true':'false');document.body.style.overflow=o?'hidden':'';
        }
        b.addEventListener('click',function(e){e.preventDefault();e.stopPropagation();toggleMenu();});
    }
    var s=document.getElementById('btnScrollTop');if(s){window.addEventListener('scroll',function(){s.classList.toggle('visible',window.scrollY>400);});s.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'});});})();
    </script>
    @stack('extra_js')
    @yield('extra_js')
</body>
</html>
