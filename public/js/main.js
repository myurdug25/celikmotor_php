// VIPMOTO - Gelişmiş JavaScript Fonksiyonları (Laravel)

// CSRF Token - Laravel meta veya cookie
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) return meta.getAttribute('content');
    return getCookie('csrftoken') || '';
}

function getCookie(name) {
    let cookieValue = null;
    if (document.cookie && document.cookie !== '') {
        const cookies = document.cookie.split(';');
        for (let i = 0; i < cookies.length; i++) {
            const cookie = cookies[i].trim();
            if (cookie.substring(0, name.length + 1) === (name + '=')) {
                cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
                break;
            }
        }
    }
    return cookieValue;
}

document.addEventListener('DOMContentLoaded', function() {
    initHeaderMenuToggle();
    initNavbarScrollEffect();
    initProductCardAnimations();
    initSliderAnimations();
    initImageGallery();
    initFavoriteFunctionality();
    initFavoriAjaxForms();
    initCartFunctionality();
    initSearchFunctionality();
    initLazyLoading();
    initFormValidations();
    initSmoothScrolling();
});

function initHeaderMenuToggle() {
    var toggle = document.getElementById('headerMenuToggle');
    var menu = document.getElementById('headerVipMenu');
    if (toggle && menu) {
        toggle.addEventListener('click', function() {
            menu.classList.toggle('open');
            toggle.setAttribute('aria-expanded', menu.classList.contains('open'));
            var icon = toggle.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars', !menu.classList.contains('open'));
                icon.classList.toggle('fa-times', menu.classList.contains('open'));
            }
        });
        document.addEventListener('click', function(e) {
            if (!menu.contains(e.target) && !toggle.contains(e.target) && menu.classList.contains('open')) {
                menu.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
                var icon = toggle.querySelector('i');
                if (icon) {
                    icon.classList.add('fa-bars');
                    icon.classList.remove('fa-times');
                }
            }
        });
    }
}

function initNavbarScrollEffect() {
    var topBar = document.querySelector('.top-promo-bar-vip') || document.querySelector('.top-promo-bar');
    if (topBar) {
        topBar.style.transform = 'translateY(0)';
        topBar.style.transition = 'none';
    }
}

function initProductCardAnimations() {
    var productCards = document.querySelectorAll('.product-card-vipmoto, .product-card-elegant, .product-card');
    productCards.forEach(function(card) {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
}

function initSliderAnimations() {
    // Bootstrap carousel - sadece Bootstrap yapısı kullanılıyorsa (hero-carousel-custom yoksa)
    var carousel = document.querySelector('#homeCarousel');
    if (!carousel || carousel.classList.contains('hero-carousel-custom')) return;
    if (typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
        var bsCarousel = bootstrap.Carousel.getInstance(carousel) || new bootstrap.Carousel(carousel, { interval: 5000, ride: 'carousel', wrap: true, pause: 'hover' });
        var prevBtn = carousel.querySelector('.carousel-control-prev');
        var nextBtn = carousel.querySelector('.carousel-control-next');
        if (prevBtn) prevBtn.addEventListener('click', function(e) { e.preventDefault(); bsCarousel.prev(); });
        if (nextBtn) nextBtn.addEventListener('click', function(e) { e.preventDefault(); bsCarousel.next(); });
    }
}

function initImageGallery() {
    var thumbnails = document.querySelectorAll('.thumbnail');
    var mainImage = document.querySelector('.main-product-image');
    thumbnails.forEach(function(thumb) {
        thumb.addEventListener('click', function() {
            document.querySelectorAll('.thumbnail').forEach(function(t) { t.classList.remove('active'); });
            this.classList.add('active');
            if (mainImage) mainImage.src = (this.src || '').replace('-thumb', '');
        });
    });
}

function initFavoriAjaxForms() {
    document.querySelectorAll('form[action*="/favori/ekle/"], form[action*="/favori/sil/"]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var url = form.getAttribute('action');
            var isSil = url.indexOf('/favori/sil/') !== -1;
            var btn = form.querySelector('button[type="submit"]');
            var icon = btn ? btn.querySelector('i') : null;
            var origHtml = btn ? btn.innerHTML : '';
            if (btn) btn.disabled = true;
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams(new FormData(form)).toString()
            }).then(function(r) { return r.json(); }).then(function(data) {
                if (data.status === 'success') {
                    if (isSil) {
                        var card = form.closest('.product-card-vipmoto, .product-card-listing-pro, .favoriler-col, .col-6, .col-lg-3, .col-md-4, .col-sm-6');
                        if (card) { card.style.transition = 'opacity 0.3s'; card.style.opacity = '0'; }
                        setTimeout(function() {
                            if (card && card.parentNode) card.remove();
                        }, 350);
                        updateFavoriPillCount(-1);
                    } else {
                        if (icon) { icon.classList.remove('far'); icon.classList.add('fas', 'text-danger'); }
                        var link = form.getAttribute('action');
                        var match = link.match(/\/favori\/ekle\/(\d+)\//);
                        if (match) {
                            form.setAttribute('action', link.replace('/favori/ekle/', '/favori/sil/').replace(/\/\d+\//, '/' + match[1] + '/'));
                            if (btn) btn.setAttribute('title', 'Favorilerden Kaldır');
                        }
                        updateFavoriPillCount(1);
                    }
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                }
            }).catch(function() {}).finally(function() {
                if (btn) { btn.disabled = false; }
            });
        });
    });
}

function updateFavoriPillCount(delta) {
    var pills = document.querySelectorAll('.header-icon-link[href*="favoriler"] .pill-count');
    if (pills.length && delta) {
        var n = Math.max(0, (parseInt(pills[0].textContent || '0') || 0) + delta);
        pills.forEach(function(p) { p.textContent = n; });
    }
}

function initFavoriteFunctionality() {
    var favoriteButtons = document.querySelectorAll('.favori-btn');
    favoriteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            this.classList.toggle('favorilendi');
            var icon = this.querySelector('i');
            if (icon) {
                if (this.classList.contains('favorilendi')) {
                    icon.classList.remove('far');
                    icon.classList.add('fas', 'text-danger');
                } else {
                    icon.classList.remove('fas', 'text-danger');
                    icon.classList.add('far');
                }
            }
            var productId = this.dataset.productId || this.getAttribute('data-product-id');
            if (productId) toggleFavorite(productId);
        });
    });
}

function toggleFavorite(productId) {
    fetch('/urunler/favori/ekle/' + productId + '/', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.status === 'success') updateFavoriteCount();
    })
    .catch(function(err) { console.error('Favori hatası:', err); });
}

function updateFavoriteCount() {
    var els = document.querySelectorAll('.favorite-count');
    var n = parseInt(els[0] ? els[0].textContent : 0) || 0;
    els.forEach(function(el) { el.textContent = n + 1; });
}

function initCartFunctionality() {
    var addBtns = document.querySelectorAll('.btn-add-to-cart');
    addBtns.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            var productId = this.dataset.productId || this.getAttribute('data-product-id');
            var productName = this.dataset.productName || this.getAttribute('data-product-name') || 'Ürün';
            var productPrice = (this.dataset.productPrice || this.getAttribute('data-product-price') || '0').replace(',', '.');
            animateCartButton(this);
            showCartNotification(productName);
            addToCart(productId, productName, parseFloat(productPrice));
        });
    });
}

function animateCartButton(button) {
    var orig = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i> Eklendi!';
    button.classList.add('btn-success');
    button.classList.remove('btn-primary');
    setTimeout(function() {
        button.innerHTML = orig;
        button.classList.add('btn-primary');
        button.classList.remove('btn-success');
    }, 2000);
}

function showCartNotification(productName) {
    var n = document.createElement('div');
    n.className = 'cart-notification position-fixed top-0 start-50 translate-middle-x mt-3';
    n.style.zIndex = '9999';
    n.innerHTML = '<div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle"></i> ' + productName + ' sepete eklendi!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    document.body.appendChild(n);
    setTimeout(function() { if (n.parentNode) n.remove(); }, 3000);
}

function addToCart(productId, productName, price) {
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
    var found = cart.find(function(i) { return i.id == productId; });
    if (found) found.quantity += 1;
    else cart.push({ id: productId, name: productName, price: price, quantity: 1 });
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
}

function updateCartCount() {
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
    var total = cart.reduce(function(s, i) { return s + (i.quantity || 0); }, 0);
    document.querySelectorAll('.cart-count, .pill-count').forEach(function(el) {
        if (el.closest && el.closest('.header-icon-link[title*="Sepet"]')) el.textContent = total;
    });
}

function updateCartTotal() {
    var cart = JSON.parse(localStorage.getItem('cart')) || [];
    var total = cart.reduce(function(s, i) { return s + (i.price || 0) * (i.quantity || 0); }, 0);
    var el = document.querySelector('.cart-total');
    if (el) el.textContent = total.toFixed(2) + ' ₺';
}

function initSearchFunctionality() {
    var searchInput = document.querySelector('#search-input');
    var searchForm = document.querySelector('#search-form') || (searchInput && searchInput.closest('form'));
    if (searchForm && searchInput) {
        searchForm.addEventListener('submit', function(e) {
            var q = (searchInput.value || '').trim();
            if (!q) e.preventDefault();
        });
    }
}

function initLazyLoading() {
    var imgs = document.querySelectorAll('img[data-src]');
    if (typeof IntersectionObserver !== 'undefined') {
        var obs = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var img = entry.target;
                    img.src = img.dataset.src || img.getAttribute('data-src');
                    img.removeAttribute('data-src');
                    img.classList.add('loaded');
                    obs.unobserve(img);
                }
            });
        });
        imgs.forEach(function(img) { obs.observe(img); });
    }
}

function initFormValidations() {
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function() { form.classList.add('was-validated'); });
    });
}

function initSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            var href = this.getAttribute('href');
            if (href === '#' || !href) return;
            var target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                var top = target.offsetTop - 120;
                window.scrollTo({ top: top, behavior: 'smooth' });
            }
        });
    });
}

window.addEventListener('load', function() {
    updateCartCount();
});
