/* ==========================================================
   Kima Pet — Product page  (public/site/js/kps-product.js)
   ========================================================== */
   (function () {
    'use strict';
  
    var root = document.getElementById('kppProduct');
    if (!root) return;
  
    var $  = function (s, r) { return (r || document).querySelector(s); };
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  
    var faNumber = new Intl.NumberFormat('fa-IR');
    var fa = function (n) { return faNumber.format(n); };
  
    var cartUrl   = root.dataset.cartUrl || '';
    var csrf      = root.dataset.csrf || '';
    var productId = root.dataset.productId;
  
    /* ---------- Toast ---------- */
    var toastEl = $('#kppToast'), toastTimer = null;
    function toast(message, type) {
      if (!toastEl) return;
      toastEl.textContent = message;
      toastEl.dataset.type = type || '';
      toastEl.classList.add('is-show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(function () { toastEl.classList.remove('is-show'); }, 2800);
    }
  
    var flash = $('#kppFlashMessage');
    if (flash) toast(flash.dataset.message, flash.dataset.type);
  
    /* ---------- State ---------- */
    var state = { variantId: null, stock: 0, limit: 20 };
  
    var variantsWrap = $('#kppVariants');
    var activeVariant = variantsWrap ? $('.kpp-variant.is-active', variantsWrap) : null;
  
    if (activeVariant) {
      state.variantId = activeVariant.dataset.variantId;
      state.stock = parseInt(activeVariant.dataset.stock, 10) || 0;
      state.limit = parseInt(activeVariant.dataset.limit, 10) || 20;
    }
  
    /* ---------- Quantity ---------- */
    var qtyInput = $('#kppQuantity');
  
    function maxQty() {
      var stock = state.stock || parseInt(qtyInput.max, 10) || 1;
      return Math.max(1, Math.min(20, state.limit || 20, stock));
    }
  
    function setQty(v) {
      v = parseInt(v, 10);
      if (!isFinite(v)) v = 1;
      var max = maxQty();
      if (v > max) toast('حداکثر تعداد قابل سفارش ' + fa(max) + ' عدد است', 'error');
      qtyInput.max = max;
      qtyInput.value = Math.max(1, Math.min(max, v));
    }
  
    $('#kppQtyPlus').addEventListener('click', function () { setQty((parseInt(qtyInput.value, 10) || 1) + 1); });
    $('#kppQtyMinus').addEventListener('click', function () { setQty((parseInt(qtyInput.value, 10) || 1) - 1); });
    qtyInput.addEventListener('change', function () { setQty(qtyInput.value); });
  
    /* ---------- Variants ---------- */
    function applyVariant(btn) {
      var price    = parseInt(btn.dataset.price, 10) || 0;
      var oldPrice = parseInt(btn.dataset.oldPrice, 10) || 0;
      var discount = parseInt(btn.dataset.discount, 10) || 0;
      var stock    = parseInt(btn.dataset.stock, 10) || 0;
  
      state.variantId = btn.dataset.variantId;
      state.stock = stock;
      state.limit = parseInt(btn.dataset.limit, 10) || 20;
  
      $$('.kpp-variant', variantsWrap).forEach(function (b) { b.classList.toggle('is-active', b === btn); });
  
      var name = $('#kppSelectedVariantName');
      if (name) name.textContent = btn.dataset.name || '';
  
      $('#kppCurrentPrice').textContent = fa(price);
      $('#kppMobilePrice').textContent = fa(price);
  
      var old = $('#kppOldPrice'), badge = $('#kppDiscountBadge'), tag = $('#kppGalleryDiscount');
      if (discount > 0) {
        old.style.visibility = 'visible';
        $('del', old).textContent = fa(oldPrice);
        badge.style.display = '';
        badge.textContent = fa(discount) + '٪ تخفیف';
        if (tag) tag.textContent = fa(discount) + '٪ تخفیف';
      } else {
        old.style.visibility = 'hidden';
        badge.style.display = 'none';
        if (tag) tag.textContent = '';
      }
  
      var skuWrap = $('#kppSkuWrapper');
      if (skuWrap) {
        skuWrap.style.display = btn.dataset.sku ? '' : 'none';
        $('#kppSku').textContent = btn.dataset.sku || '';
      }
  
      var low = $('#kppStockLow');
      if (low) {
        low.style.display = stock > 0 && stock <= 5 ? '' : 'none';
        low.textContent = 'تنها ' + fa(stock) + ' عدد باقی مانده';
      }
  
      setQty(qtyInput.value);
    }
  
    if (variantsWrap) {
      variantsWrap.addEventListener('click', function (e) {
        var btn = e.target.closest('.kpp-variant');
        if (!btn || btn.disabled) return;
        applyVariant(btn);
      });
    }
  
    /* ---------- Gallery ---------- */
    var mainImage = $('#kppMainImage');
    var thumbsWrap = $('#kppGalleryThumbs');
    var gallery = thumbsWrap
      ? $$('.kpp-thumb', thumbsWrap).map(function (t) { return { src: t.dataset.image, alt: t.dataset.alt }; })
      : [{ src: mainImage.src, alt: mainImage.alt }];
    var galleryIndex = 0;
  
    function showImage(i) {
      galleryIndex = (i + gallery.length) % gallery.length;
      var item = gallery[galleryIndex];
      mainImage.src = item.src;
      mainImage.alt = item.alt;
      if (thumbsWrap) {
        $$('.kpp-thumb', thumbsWrap).forEach(function (t, idx) {
          t.classList.toggle('is-active', idx === galleryIndex);
        });
      }
      var lbImg = $('#kppLightboxImage');
      if (lbImg) { lbImg.src = item.src; lbImg.alt = item.alt; }
    }
  
    if (thumbsWrap) {
      thumbsWrap.addEventListener('click', function (e) {
        var t = e.target.closest('.kpp-thumb');
        if (!t) return;
        showImage($$('.kpp-thumb', thumbsWrap).indexOf(t));
      });
    }
  
    /* ---------- Lightbox ---------- */
    var lightbox = $('#kppLightbox');
  
    function openLightbox() {
      lightbox.classList.toggle('is-single', gallery.length < 2);
      lightbox.classList.add('is-open');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.classList.add('kpp-no-scroll');
      showImage(galleryIndex);
    }
    function closeLightbox() {
      lightbox.classList.remove('is-open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('kpp-no-scroll');
    }
  
    $('#kppGalleryMain').addEventListener('click', function (e) {
      if (e.target.closest('#kppWishlist')) return;
      openLightbox();
    });
    $('#kppOpenLightbox').addEventListener('click', function (e) { e.stopPropagation(); openLightbox(); });
    $('#kppCloseLightbox').addEventListener('click', closeLightbox);
    $('#kppLightboxPrev').addEventListener('click', function () { showImage(galleryIndex - 1); });
    $('#kppLightboxNext').addEventListener('click', function () { showImage(galleryIndex + 1); });
    lightbox.addEventListener('click', function (e) { if (e.target === lightbox) closeLightbox(); });
  
    document.addEventListener('keydown', function (e) {
      if (!lightbox.classList.contains('is-open')) return;
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') showImage(galleryIndex + 1);
      if (e.key === 'ArrowRight') showImage(galleryIndex - 1);
    });
  
    /* ---------- Wishlist (UI) ---------- */
    var wish = $('#kppWishlist');
    wish.addEventListener('click', function (e) {
      e.stopPropagation();
      var active = wish.classList.toggle('is-active');
      toast(active ? 'به علاقه‌مندی‌ها اضافه شد' : 'از علاقه‌مندی‌ها حذف شد');
      // TODO: اتصال به route علاقه‌مندی‌ها
    });
  
    /* ---------- Add to cart ---------- */
    var addBtn = $('#kppAddToCart');
    var addBtnMobile = $('#kppMobileAddToCart');
  
    function addToCart() {
      if (addBtn.disabled) return;
  
      if (!cartUrl) {
        toast('مسیر افزودن به سبد هنوز تنظیم نشده است', 'error');
        return;
      }
  
      var payload = {
        product_id: productId,
        variant_id: state.variantId,
        quantity: parseInt(qtyInput.value, 10) || 1
      };
  
      addBtn.classList.add('is-loading');
  
      fetch(cartUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf,
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(payload)
      })
        .then(function (res) {
          return res.json().catch(function () { return {}; }).then(function (data) {
            return { ok: res.ok, data: data };
          });
        })
        .then(function (r) {
          if (!r.ok) {
            toast(r.data.message || 'افزودن به سبد انجام نشد', 'error');
            return;
          }
          toast(r.data.message || 'محصول به سبد خرید اضافه شد', 'success');
          window.dispatchEvent(new CustomEvent('kpp:cart-updated', { detail: r.data }));
        })
        .catch(function () { toast('خطا در ارتباط با سرور', 'error'); })
        .finally(function () { addBtn.classList.remove('is-loading'); });
    }
  
    addBtn.addEventListener('click', addToCart);
    if (addBtnMobile) addBtnMobile.addEventListener('click', addToCart);
  
    /* ---------- Hide mobile bar while main buy button is visible ---------- */
    var mobileBar = $('#kppMobileBuybar');
    if (mobileBar && 'IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        mobileBar.style.transform = entries[0].isIntersecting ? 'translateY(110%)' : '';
      }, { threshold: 0.1 }).observe(addBtn);
      mobileBar.style.transition = 'transform .25s';
    }
  
    /* ---------- Review form: require rating ---------- */
    var reviewForm = $('#kppReviewForm');
    if (reviewForm) {
      reviewForm.addEventListener('submit', function (e) {
        if (!$('input[name="rating"]:checked', reviewForm)) {
          e.preventDefault();
          toast('لطفاً امتیاز خود را انتخاب کنید', 'error');
        }
      });
    }
  })();