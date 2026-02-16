@extends('base')

@section('title', 'Teslimat ve İade - ' . (optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar'))
@section('body_class', 'static-page-body')
@section('content')
<div class="static-page-modern">
    <div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="mb-2">Teslimat ve İade</h1>
            <p class="text-muted mb-4">Teslimat süreleri, kargo koşulları ve cayma hakkı — Son güncelleme: {{ now()->translatedFormat('d F Y') }}</p>
            <hr class="my-4">

            <div class="legal-content">
                <p class="lead">{{ optional($site_ayari)->site_adi ?? 'Çelik Motor Aksesuar' }} olarak siparişlerinizin zamanında ve güvenli şekilde size ulaşmasını hedefliyoruz. Aşağıda teslimat süreleri, kargo seçenekleri, ücretsiz kargo koşulları ve iade/cayma hakkına ilişkin detayları bulabilirsiniz.</p>

                <h2 class="h5 mt-4 mb-2">1. Sipariş Onayı ve Hazırlık</h2>
                <p>Siparişiniz ödeme onayı aldıktan sonra kesinleşir. Stok durumuna göre siparişler genellikle <strong>1–3 iş günü</strong> içinde kargoya teslim edilir. Özel ürünler veya yoğun dönemlerde bu süre birkaç iş günü uzayabilir; bu durumda e-posta veya SMS ile bilgilendirilirsiniz.</p>

                <h2 class="h5 mt-4 mb-2">2. Teslimat Süreleri</h2>
                <p>Teslimat süresi, kargoya verilme tarihinden itibaren hesaplanır ve bölgeye göre değişir:</p>
                <ul>
                    <li><strong>İl merkezleri:</strong> Genellikle 2–4 iş günü</li>
                    <li><strong>İlçe ve diğer bölgeler:</strong> 3–6 iş günü</li>
                    <li><strong>Uzak bölgeler / ada:</strong> 5–7 iş günü</li>
                </ul>
                <p class="text-muted small">* Yoğunluk ve hava koşulları süreyi etkileyebilir. Tahmini teslimat tarihi sipariş onay e-postasında ve "Siparişlerim" sayfasında yer alır.</p>

                <h2 class="h5 mt-4 mb-2">3. Kargo Ücreti ve Ücretsiz Kargo</h2>
                <p>Belirli bir tutarın üzerindeki siparişlerde kargo ücreti tarafımızca karşılanır. Güncel ücretsiz kargo limiti ve kargo ücreti sepette ve sipariş özetinde gösterilir. Kampanya dönemlerinde farklı limitler uygulanabilir; bu durum sitede duyurulur.</p>

                <h2 class="h5 mt-4 mb-2">4. Kargo Takibi</h2>
                <p>Siparişiniz kargoya verildiğinde takip numarası e-posta ve/veya SMS ile size iletilir. <strong>Hesabım → Siparişlerim</strong> sayfasından sipariş durumunu ve kargo takip linkini görebilirsiniz. Takip numarası ile kargo firmasının sitesinden de anlık takip yapabilirsiniz.</p>

                <h2 class="h5 mt-4 mb-2">5. Teslim Alma</h2>
                <p>Ürün teslim alınırken kargo görevlisi huzurunda paketin hasarlı veya eksik olup olmadığını kontrol etmenizi öneririz. Hasarlı/eksik teslimatta kargo yetkilisi ile tutanak tutulması, sonraki iade veya değişim işlemlerini kolaylaştırır.</p>

                <h2 class="h5 mt-4 mb-2">6. Cayma Hakkı (İade)</h2>
                <p>6502 sayılı Tüketicinin Korunması Hakkında Kanun ve Mesafeli Sözleşmeler Yönetmeliği uyarınca, <strong>ürünü teslim aldığınız tarihten itibaren 14 gün</strong> içinde herhangi bir gerekçe göstermeksizin cayma hakkınızı kullanabilirsiniz.</p>
                <ul>
                    <li>Cayma bildirimi bu süre içinde bize (yazılı veya kalıcı veri saklayıcı ile) yapılmalıdır.</li>
                    <li>İade edilecek ürün kullanılmamış, orijinal ambalajında ve aksesuarlarıyla birlikte olmalıdır.</li>
                    <li>İade kargo ücreti, yasal düzenlemelere uygun şekilde belirlenir; bilgi için <a href="{{ route('iletisim') }}">iletişim</a> sayfamızdan bize yazabilirsiniz.</li>
                    <li>Ödeme iadeniz, iade paketinin tarafımıza ulaşması ve kontrolün tamamlanmasından sonra aynı ödeme yöntemiyle yapılır.</li>
                </ul>
                <p class="text-muted small">Cayma hakkı kapsamı dışında kalan haller (özelleştirilmiş ürün, tüketici ihtiyacına özel hazırlanan ürün vb.) yasada belirtildiği şekildedir.</p>

                <h2 class="h5 mt-4 mb-2">7. Ayıplı Ürün ve Garanti</h2>
                <p>Teslim aldığınız ürün ayıplı ise (kusurlu, hasarlı, eksik parça vb.) Tüketici Kanunu kapsamında haklarınız saklıdır. Bu durumda en kısa sürede müşteri hizmetlerimize bildirimde bulunun; gerekirse fotoğraf/video ile destekleyebilirsiniz. Tamir, değişim veya bedel iadesi süreçleri yasal sürelere uygun şekilde yürütülür.</p>

                <h2 class="h5 mt-4 mb-2">8. Beden / Model Değişimi</h2>
                <p>Beden veya model değişimi talepleriniz için önce cayma hakkı kapsamında iade yapıp ardından yeni sipariş verebilir veya <a href="{{ route('iletisim') }}">iletişim</a> sayfamızdan bize yazarak stok durumuna göre değişim talebinde bulunabilirsiniz.</p>

                <h2 class="h5 mt-4 mb-2" id="beden-tablosu">9. Beden Tablosu (Rehber)</h2>
                <p>Motosiklet kıyafetleri ve ekipmanları için genel beden rehberi aşağıdadır. Ürünlere göre ölçüler değişebilir; kesin bilgi için ürün sayfasındaki beden tablosunu kontrol ediniz.</p>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Beden</th>
                                <th>Göğüs (cm)</th>
                                <th>Bel (cm)</th>
                                <th>Kalça (cm)</th>
                                <th>Boy (cm)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>XS</td><td>82–86</td><td>64–68</td><td>86–90</td><td>160–165</td></tr>
                            <tr><td>S</td><td>86–90</td><td>68–72</td><td>90–94</td><td>165–170</td></tr>
                            <tr><td>M</td><td>90–94</td><td>72–76</td><td>94–98</td><td>170–175</td></tr>
                            <tr><td>L</td><td>94–98</td><td>76–80</td><td>98–102</td><td>175–180</td></tr>
                            <tr><td>XL</td><td>98–102</td><td>80–84</td><td>102–106</td><td>180–185</td></tr>
                            <tr><td>2XL</td><td>102–106</td><td>84–88</td><td>106–110</td><td>185–190</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="text-muted small">Ürün bazında farklı ölçü tabloları olabilir; lütfen ürün detay sayfasındaki bilgilere göre karar veriniz.</p>

                <p class="mt-4 mb-0"><a href="{{ route('iletisim') }}" class="btn btn-outline-danger">Sorularınız için iletişime geçin</a></p>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
