
(function () {
  'use strict';

  const $ = id => document.getElementById(id);
  const exists = id => Boolean($(id));

  const fa = n => Number(n || 0).toLocaleString('fa-IR');

  const toEn = s => String(s == null ? '' : s)
      .replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
      .replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));

  const toFa = s => String(s).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);

  const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g, c => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;'
  }[c]));

  const freeShippingLimit = Number(window.__KIMA__?.freeShippingLimit || 2000000);
  const SHOP_URL = '/products';

  let toastTimer = null;
  let activeCategory = null;
  let activePet = null;

  function showToast(message) {
      const toast = $('toast');

      if (!toast) {
          console.info('[Kima Pet]', message);
          return;
      }

      toast.textContent = message;
      toast.classList.add('show');

      clearTimeout(toastTimer);

      toastTimer = setTimeout(() => {
          toast.classList.remove('show');
      }, 2500);
  }

  function discountPercent(price, old) {
      if (!old || old <= price) return 0;
      return Math.round((old - price) / old * 100);
  }

  function setBusy(button, on) {
      if (!button) return;

      button.disabled = on;
      button.classList.toggle('load', on);
  }

  function safeRelativePath(value) {
      if (!value || typeof value !== 'string') return null;

      try {
          const url = new URL(value, window.location.origin);

          if (url.origin !== window.location.origin) return null;
          if (!url.pathname.startsWith('/') || url.pathname.startsWith('//')) return null;

          return url.pathname + url.search + url.hash;
      } catch (e) {
          return null;
      }
  }

  /* =====================================================
     MOBILE NAVIGATION
  ===================================================== */

  const nav = $('nav');
  const burger = $('bg');

  function closeNav() {
      if (!nav || !burger) return;

      nav.classList.remove('open');
      burger.setAttribute('aria-expanded', 'false');
      burger.setAttribute('aria-label', 'باز کردن منو');
  }

  if (nav && burger) {
      burger.addEventListener('click', function () {
          const open = nav.classList.toggle('open');

          burger.setAttribute('aria-expanded', String(open));
          burger.setAttribute(
              'aria-label',
              open ? 'بستن منو' : 'باز کردن منو'
          );
      });

      nav.querySelectorAll('a').forEach(link => {
          link.addEventListener('click', closeNav);
      });

      document.addEventListener('click', function (event) {
          if (
              !nav.contains(event.target) &&
              !burger.contains(event.target)
          ) {
              closeNav();
          }
      });
  }

  /* =====================================================
     HOME FILTERS
  ===================================================== */

  const productCards = Array.from(
      document.querySelectorAll('.row.p>.c')
  );

  function applyFilters() {
      let visibleCount = 0;

      productCards.forEach(card => {
          const categoryMatch =
              !activeCategory ||
              card.dataset.category === activeCategory;

          const petMatch =
              !activePet ||
              !card.dataset.pet ||
              card.dataset.pet === 'both' ||
              card.dataset.pet === activePet;

          const visible = categoryMatch && petMatch;

          card.hidden = !visible;

          if (visible) visibleCount++;
      });

      document.querySelectorAll('.row.p').forEach(row => {
          row.hidden = !Array.from(row.children).some(
              card => !card.hidden
          );
      });

      const emptyEl = $('emptySearch');
      if (emptyEl) {
          emptyEl.classList.toggle('show', visibleCount === 0);
      }

      const resetEl = $('resetProducts');
      if (resetEl) {
          resetEl.hidden = !(activeCategory || activePet);
      }

      const statusEl = $('filterStatus');
      if (statusEl) {
          statusEl.textContent =
              (activeCategory || activePet)
                  ? fa(visibleCount) + ' محصول پیدا شد'
                  : '';
      }
  }

  function resetFilters() {
      activeCategory = null;
      activePet = null;
      applyFilters();
  }

  document.querySelectorAll('.cat-card[data-category]').forEach(link => {
      link.addEventListener('click', function (event) {
          event.preventDefault();

          activeCategory = this.dataset.category;
          activePet = null;

          applyFilters();

          $('products')?.scrollIntoView({ behavior: 'smooth' });
      });
  });

  document.querySelectorAll('[data-pet-filter]').forEach(link => {
      link.addEventListener('click', function (event) {
          event.preventDefault();

          activePet = this.dataset.petFilter;
          activeCategory = null;

          applyFilters();

          $('products')?.scrollIntoView({ behavior: 'smooth' });
      });
  });

  $('resetProducts')?.addEventListener('click', resetFilters);

  /* =====================================================
     ACCOUNT / AUTHENTICATION
  ===================================================== */

  const API = window.__KIMA__ || {};
  const ROUTES = API.routes || {};

  const AUTH_KEY = 'kimapet_user';
  const REDIRECT_KEY = 'kimapet_login_redirect';

  const OTP_LEN = 5;
  const OTP_SECONDS = 120;

  let user = API.user || null;

  try {
      if (user) {
          localStorage.setItem(AUTH_KEY, JSON.stringify(user));
      } else {
          localStorage.removeItem(AUTH_KEY);
      }
  } catch (e) {}

  let activeModal = null;
  let modalReturnFocus = null;

  let pendingPhone = '';
  let otpTimerId = null;
  let otpLeft = 0;
  let otpBusy = false;

  let currentAddresses = [];
  let editingAddressId = null;

  let loginRedirect = null;

  try {
      loginRedirect = safeRelativePath(
          sessionStorage.getItem(REDIRECT_KEY)
      );
  } catch (e) {}

  function saveUser() {
      try {
          if (user) {
              localStorage.setItem(AUTH_KEY, JSON.stringify(user));
          } else {
              localStorage.removeItem(AUTH_KEY);
          }
      } catch (e) {}
  }

  function normalizePhone(raw) {
      let digits = toEn(raw).replace(/\D/g, '');

      if (digits.startsWith('0098')) {
          digits = digits.slice(4);
      } else if (digits.startsWith('98') && digits.length === 12) {
          digits = digits.slice(2);
      }

      if (digits.length === 10 && digits[0] === '9') {
          digits = '0' + digits;
      }

      return digits;
  }

  function isValidPhone(phone) {
      return /^09\d{9}$/.test(phone);
  }

  function formatPhone(phone) {
      phone = String(phone || '');
      return toFa(
          phone.slice(0, 4) + ' ' +
          phone.slice(4, 7) + ' ' +
          phone.slice(7)
      );
  }

  /* ---------------- API AUTH ---------------- */

  async function requestOtp(phone) {
      try {
          const res = await fetch(ROUTES.otpSend, {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': API.csrf
              },
              body: JSON.stringify({ mobile: phone })
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              message: data.message || ''
          };
      } catch (e) {
          return {
              ok: false,
              message: 'خطای شبکه. دوباره تلاش کنید.'
          };
      }
  }

  async function verifyOtp(phone, code) {
      try {
          const res = await fetch(ROUTES.otpVerify, {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': API.csrf
              },
              body: JSON.stringify({
                  mobile: phone,
                  code: code
              })
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              message: data.message || '',
              user: data.user || null
          };
      } catch (e) {
          return {
              ok: false,
              message: 'خطای شبکه.'
          };
      }
  }

  async function apiLogout() {
      try {
          const res = await fetch(ROUTES.logout, {
              method: 'POST',
              headers: {
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': API.csrf
              }
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;
      } catch (e) {}
  }

  async function apiUpdateProfile(name, email) {
      try {
          const res = await fetch(ROUTES.profile, {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': API.csrf
              },
              body: JSON.stringify({ name, email })
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              message: data.message || '',
              user: data.user || null
          };
      } catch (e) {
          return {
              ok: false,
              message: 'خطای شبکه.'
          };
      }
  }

  /* ---------------- API ADDRESSES ---------------- */

  async function apiAddressesIndex() {
      try {
          const res = await fetch(ROUTES.addressesIndex, {
              headers: {
                  'Accept': 'application/json',
                  'X-Requested-With': 'XMLHttpRequest'
              }
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              addresses: data.addresses || [],
              message: data.message || ''
          };
      } catch (e) {
          return {
              ok: false,
              addresses: [],
              message: 'خطای شبکه.'
          };
      }
  }

  async function apiAddressStore(payload) {
      try {
          const res = await fetch(ROUTES.addressesStore, {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-Requested-With': 'XMLHttpRequest',
                  'X-CSRF-TOKEN': API.csrf
              },
              body: JSON.stringify(payload)
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              message: data.message || '',
              address: data.address || null,
              user: data.user || null
          };
      } catch (e) {
          return {
              ok: false,
              message: 'خطای شبکه.'
          };
      }
  }

  async function apiAddressUpdate(id, payload) {
      try {
          const url = ROUTES.addressesUpdate.replace(
              '__ID__',
              encodeURIComponent(id)
          );

          const res = await fetch(url, {
              method: 'PUT',
              headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-Requested-With': 'XMLHttpRequest',
                  'X-CSRF-TOKEN': API.csrf
              },
              body: JSON.stringify(payload)
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              message: data.message || '',
              address: data.address || null,
              user: data.user || null
          };
      } catch (e) {
          return {
              ok: false,
              message: 'خطای شبکه.'
          };
      }
  }

  async function apiAddressDelete(id) {
      try {
          const url = ROUTES.addressesDelete.replace(
              '__ID__',
              encodeURIComponent(id)
          );

          const res = await fetch(url, {
              method: 'DELETE',
              headers: {
                  'Accept': 'application/json',
                  'X-Requested-With': 'XMLHttpRequest',
                  'X-CSRF-TOKEN': API.csrf
              }
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              message: data.message || ''
          };
      } catch (e) {
          return {
              ok: false,
              message: 'خطای شبکه.'
          };
      }
  }

  async function apiAddressDefault(id) {
      try {
          const url = ROUTES.addressesDefault.replace(
              '__ID__',
              encodeURIComponent(id)
          );

          const res = await fetch(url, {
              method: 'PATCH',
              headers: {
                  'Accept': 'application/json',
                  'X-Requested-With': 'XMLHttpRequest',
                  'X-CSRF-TOKEN': API.csrf
              }
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              message: data.message || ''
          };
      } catch (e) {
          return {
              ok: false,
              message: 'خطای شبکه.'
          };
      }
  }

  /* ---------------- MODALS ---------------- */

  (function () {
      const vv = window.visualViewport;

      if (!vv) return;

      const root = document.documentElement;

      function syncVV() {
          root.style.setProperty('--vv-h', vv.height + 'px');
          root.style.setProperty('--vv-top', vv.offsetTop + 'px');
      }

      vv.addEventListener('resize', syncVV);
      vv.addEventListener('scroll', syncVV);

      syncVV();
  })();

  function openModal(modal) {
    if (!modal) return;
    if (activeModal === modal) return;
    if (typeof closeSearch === 'function') closeSearch();

    if (activeModal) {
        activeModal.classList.remove('open');
        activeModal.setAttribute('inert', '');
        activeModal.setAttribute('aria-hidden', 'true');
    } else {
        modalReturnFocus = document.activeElement;
    }

    modal.classList.add('open');
    modal.removeAttribute('inert');
    modal.setAttribute('aria-hidden', 'false');

    $('mov')?.classList.add('on');
    document.body.classList.add('lock');   // ✅ این خط از قبل بود، کافیه

    activeModal = modal;
    modal.focus({ preventScroll: true });
}
  function closeModal() {
      if (!activeModal) return;

      activeModal.classList.remove('open');
      activeModal.setAttribute('inert', '');
      activeModal.setAttribute('aria-hidden', 'true');

      activeModal = null;

      $('mov')?.classList.remove('on');

      if (
          !$('sp')?.classList.contains('open') &&
          !$('cart')?.classList.contains('open') &&
          !$('addrModal')?.classList.contains('open')
      ) {
          document.body.classList.remove('lock');
      }

      stopOtpTimer();

      if (
          modalReturnFocus &&
          typeof modalReturnFocus.focus === 'function'
      ) {
          modalReturnFocus.focus({ preventScroll: true });
      }

      modalReturnFocus = null;
  }

  $('mov')?.addEventListener('click', closeModal);

  document.querySelectorAll('[data-close]').forEach(button => {
      button.addEventListener('click', closeModal);
  });

  /* ---------------- OTP ELEMENTS ---------------- */

  const otpBox = $('otpBoxes');
  const otpInputs = otpBox
      ? Array.from(otpBox.querySelectorAll('input'))
      : [];

  function setPhoneError(message) {
      if ($('phoneErr')) {
          $('phoneErr').textContent = message;
      }

      $('phoneBox')?.classList.toggle('err', Boolean(message));
  }

  function showLoginStep(step) {
      if ($('stepPhone')) {
          $('stepPhone').hidden = step !== 'phone';
      }

      if ($('stepOtp')) {
          $('stepOtp').hidden = step !== 'otp';
      }
  }

  function setOtpError(message) {
      if ($('otpErr')) {
          $('otpErr').textContent = message;
      }

      if (!otpBox) return;

      otpBox.classList.remove('err');

      if (message) {
          void otpBox.offsetWidth;
          otpBox.classList.add('err');
      }
  }

  function getOtp() {
      return otpInputs.map(input => input.value).join('');
  }

  function clearOtp() {
      otpInputs.forEach(input => {
          input.value = '';
      });

      setOtpError('');
  }

  function stopOtpTimer() {
      clearInterval(otpTimerId);
      otpTimerId = null;
  }

  function renderOtpTimer() {
      const timer = $('otpTimer');
      if (!timer) return;

      const minutes = String(Math.floor(otpLeft / 60)).padStart(2, '0');
      const seconds = String(otpLeft % 60).padStart(2, '0');

      timer.textContent =
          'ارسال مجدد کد تا ' + toFa(minutes + ':' + seconds);
  }

  function startOtpTimer() {
      stopOtpTimer();

      otpLeft = OTP_SECONDS;

      if ($('otpResend')) $('otpResend').hidden = true;
      if ($('otpTimer')) $('otpTimer').hidden = false;

      renderOtpTimer();

      otpTimerId = setInterval(() => {
          otpLeft--;

          if (otpLeft <= 0) {
              stopOtpTimer();

              if ($('otpTimer')) $('otpTimer').hidden = true;
              if ($('otpResend')) $('otpResend').hidden = false;

              return;
          }

          renderOtpTimer();
      }, 1000);
  }

  function resetLogin() {
      pendingPhone = '';
      otpBusy = false;

      stopOtpTimer();

      if ($('phoneInput')) $('phoneInput').value = '';

      setPhoneError('');
      clearOtp();

      setBusy($('sendOtp'), false);
      setBusy($('verifyOtp'), false);

      showLoginStep('phone');
  }

  function openLogin() {
      resetLogin();
      openModal($('loginModal'));
  }

  function fillOtp(startIndex, digits) {
      digits.split('').forEach((digit, offset) => {
          const input = otpInputs[startIndex + offset];

          if (input) input.value = digit;
      });

      const next = Math.min(
          startIndex + digits.length,
          OTP_LEN - 1
      );

      otpInputs[next]?.focus({ preventScroll: true });

      if (getOtp().length === OTP_LEN) {
          submitOtp();
      }
  }

  async function submitOtp() {
      if (otpBusy) return;

      const code = getOtp();

      if (code.length !== OTP_LEN) {
          setOtpError('کد تایید را کامل وارد کنید.');
          return;
      }

      otpBusy = true;

      setBusy($('verifyOtp'), true);

      try {
          const result = await verifyOtp(pendingPhone, code);

          if (result.ok) {
              completeLogin(result.user);
          } else {
              clearOtp();

              setOtpError(
                  result.message || 'کد واردشده صحیح نیست.'
              );

              otpInputs[0]?.focus({ preventScroll: true });
          }
      } catch (error) {
          setOtpError('خطا در تایید کد. دوباره تلاش کنید.');
      } finally {
          otpBusy = false;
          setBusy($('verifyOtp'), false);
      }
  }

  otpInputs.forEach((input, index) => {
      input.addEventListener('input', function () {
          const digits = toEn(this.value).replace(/\D/g, '');

          this.value = '';

          if (!digits) return;

          if ($('otpErr')?.textContent) {
              setOtpError('');
          }

          fillOtp(index, digits.slice(0, OTP_LEN - index));
      });

      input.addEventListener('keydown', function (event) {
          if (
              event.key === 'Backspace' &&
              !this.value &&
              index > 0
          ) {
              otpInputs[index - 1].value = '';
              otpInputs[index - 1].focus({ preventScroll: true });
              event.preventDefault();
          } else if (
              event.key === 'ArrowLeft' &&
              index > 0
          ) {
              otpInputs[index - 1].focus({ preventScroll: true });
              event.preventDefault();
          } else if (
              event.key === 'ArrowRight' &&
              index < OTP_LEN - 1
          ) {
              otpInputs[index + 1].focus({ preventScroll: true });
              event.preventDefault();
          }
      });

      input.addEventListener('paste', function (event) {
          const text = (
              event.clipboardData || window.clipboardData
          ).getData('text');

          const digits = toEn(text)
              .replace(/\D/g, '')
              .slice(0, OTP_LEN);

          if (!digits) return;

          event.preventDefault();

          clearOtp();
          fillOtp(0, digits);
      });

      input.addEventListener('focus', function () {
          this.select();
      });
  });

  if ($('phoneInput')) {
      $('phoneInput').addEventListener('input', function () {
          this.value = toEn(this.value).replace(/[^\d+]/g, '');

          if ($('phoneErr')?.textContent) {
              setPhoneError('');
          }
      });
  }

  if ($('stepPhone')) {
      $('stepPhone').addEventListener('submit', async function (event) {
          event.preventDefault();

          if ($('sendOtp')?.disabled) return;

          const phone = normalizePhone($('phoneInput')?.value || '');

          if (!isValidPhone(phone)) {
              setPhoneError(
                  'شماره موبایل معتبر نیست. مثال: ۰۹۱۲۳۴۵۶۷۸۹'
              );
              return;
          }

          setPhoneError('');
          setBusy($('sendOtp'), true);

          try {
              const result = await requestOtp(phone);

              if (!result.ok) {
                  setPhoneError(
                      result.message || 'ارسال کد با مشکل روبه‌رو شد.'
                  );
                  return;
              }

              pendingPhone = phone;

              if ($('otpPhone')) {
                  $('otpPhone').textContent = formatPhone(phone);
              }

              clearOtp();
              showLoginStep('otp');
              startOtpTimer();

              activeModal?.focus({ preventScroll: true });
          } catch (error) {
              setPhoneError(
                  'ارسال کد با مشکل روبه‌رو شد. دوباره تلاش کنید.'
              );
          } finally {
              setBusy($('sendOtp'), false);
          }
      });
  }

  $('otpResend')?.addEventListener('click', async function () {
      this.disabled = true;

      try {
          const result = await requestOtp(pendingPhone);

          if (!result.ok) {
              throw new Error(
                  result.message || 'ارسال مجدد کد ناموفق بود.'
              );
          }

          clearOtp();
          startOtpTimer();

          showToast('کد جدید ارسال شد.');
      } catch (error) {
          showToast(error.message || 'ارسال مجدد کد ناموفق بود.');
      } finally {
          this.disabled = false;
      }
  });

  $('otpBack')?.addEventListener('click', function () {
      stopOtpTimer();
      clearOtp();
      showLoginStep('phone');
  });

  $('stepOtp')?.addEventListener('submit', function (event) {
      event.preventDefault();
      submitOtp();
  });

  function completeLogin(serverUser) {
      const u = serverUser || {};

      user = {
          phone: u.phone || pendingPhone,
          name: u.name || '',
          email: u.email || '',
          joined: u.joined || Date.now()
      };

      saveUser();
      updateAuthUI();

      closeModal();

      showToast('با موفقیت وارد شدید. خوش آمدید 🐾');

      let destination = loginRedirect;

      try {
          destination = destination ||
              safeRelativePath(sessionStorage.getItem(REDIRECT_KEY));

          sessionStorage.removeItem(REDIRECT_KEY);
      } catch (e) {}

      loginRedirect = null;

      if (destination) {
          window.location.assign(destination);
      }
  }

  function updateAuthUI() {
      const button = $('accountBtn');
      const avatar = $('accAv');

      const initial = user && user.name
          ? Array.from(user.name.trim())[0]
          : '';

      if (button) {
          button.classList.toggle('logged', Boolean(user));
          button.classList.toggle('has-name', Boolean(initial));

          button.setAttribute(
              'aria-label',
              user ? 'حساب کاربری من' : 'ورود یا ثبت‌نام'
          );
      }

      if (avatar) {
          avatar.hidden = !initial;
          avatar.textContent = initial || '';
      }
  }

  /* ---------------- ACCOUNT VIEWS ---------------- */

  const ACC_VIEWS = [
      'accMenu',
      'accEditView',
      'accAddressView',
      'accAddressForm'
  ];

  function showAccView(view) {
      ACC_VIEWS.forEach(id => {
          const el = $(id);

          if (el) {
              el.hidden = id !== view;
          }
      });
  }

  function renderAccount() {
      if (!user) return;

      const initial = user.name
          ? Array.from(user.name.trim())[0]
          : '🐾';

      if ($('accAvatar')) $('accAvatar').textContent = initial;
      if ($('accTitle')) $('accTitle').textContent =
          user.name || 'کاربر Kima Pet';

      if ($('accPhone')) $('accPhone').textContent =
          formatPhone(user.phone);

      if ($('accName')) $('accName').textContent =
          user.name || 'ثبت نشده';

      if ($('accEmail')) $('accEmail').textContent =
          user.email || 'ثبت نشده';

      if ($('accJoined')) {
          $('accJoined').textContent = new Date(
              user.joined || Date.now()
          ).toLocaleDateString('fa-IR', {
              year: 'numeric',
              month: 'long',
              day: 'numeric'
          });
      }
  }

  function openAccount() {
      renderAccount();
      showAccView('accMenu');
      openModal($('accountModal'));
  }

  $('accountBtn')?.addEventListener('click', function () {
      if (user) {
          openAccount();
      } else {
          openLogin();
      }
  });

 
document.querySelectorAll('.acc-menu a[data-acc]').forEach(link => {
  link.addEventListener('click', function (event) {

      const acc = this.dataset.acc;

      // سفارش‌ها صفحه مستقل دارند؛ اجازه بده لینک اجرا شود.
      if (acc === 'سفارش‌های من') {
          return;
      }

      event.preventDefault();

      if (acc === 'آدرس‌های من') {
          openAddresses();
          return;
      }

      showToast('بخش «' + acc + '» به‌زودی متصل می‌شود.');
  });
});


  $('accEditBtn')?.addEventListener('click', function () {
      if ($('editName')) $('editName').value = user?.name || '';
      if ($('editEmail')) $('editEmail').value = user?.email || '';
      if ($('editErr')) $('editErr').textContent = '';

      showAccView('accEditView');
  });

  function leaveEdit() {
      showAccView('accMenu');
  }

  $('editBack')?.addEventListener('click', leaveEdit);
  $('editCancel')?.addEventListener('click', leaveEdit);

  $('accEditView')?.addEventListener('submit', async function (event) {
      event.preventDefault();

      const name = $('editName')?.value.trim() || '';
      const email = $('editEmail')?.value.trim() || '';

      if (
          email &&
          !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)
      ) {
          if ($('editErr')) {
              $('editErr').textContent = 'ایمیل واردشده معتبر نیست.';
          }
          return;
      }

      const btn = this.querySelector('button[type="submit"]');

      setBusy(btn, true);

      try {
          const result = await apiUpdateProfile(name, email);

          if (!result.ok) {
              if ($('editErr')) {
                  $('editErr').textContent =
                      result.message || 'ذخیره ناموفق بود.';
              }
              return;
          }

          user.name = name;
          user.email = email;

          saveUser();
          updateAuthUI();
          renderAccount();

          showAccView('accMenu');
          showToast('اطلاعات حساب ذخیره شد.');
      } catch (error) {
          if ($('editErr')) {
              $('editErr').textContent =
                  'خطای شبکه. دوباره تلاش کنید.';
          }
      } finally {
          setBusy(btn, false);
      }
  });

  /* ---------------- ADDRESS MANAGEMENT ---------------- */

  async function openAddresses() {
      showAccView('accAddressView');

      if ($('addrList')) {
          $('addrList').innerHTML =
              '<div class="addr-empty">در حال بارگذاری...</div>';
      }

      const result = await apiAddressesIndex();

      if (!result.ok) {
          if ($('addrList')) {
              $('addrList').innerHTML =
                  '<div class="addr-empty">خطا در دریافت آدرس‌ها.</div>';
          }
          return;
      }

      currentAddresses = result.addresses || [];

      renderAddressList();
  }

  function renderAddressList() {
      const list = $('addrList');

      if (!list) return;

      if (!currentAddresses.length) {
          list.innerHTML = `
              <div class="addr-empty">
                  <svg viewBox="0 0 24 24" stroke-width="1.5">
                      <path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z"/>
                      <circle cx="12" cy="10" r="2.5"/>
                  </svg>
                  <p>هنوز آدرسی ثبت نکرده‌اید.</p>
              </div>
          `;
          return;
      }

      list.innerHTML = currentAddresses.map(a => {
          const title = a.title || 'آدرس';

          const badge = a.is_default
              ? '<span class="addr-badge">پیش‌فرض</span>'
              : '';

          const mobile = toFa(a.recipient_mobile || '');

          const postal = a.postal_code
              ? ' · کد پستی: ' + toFa(a.postal_code)
              : '';

          return `
              <div class="addr-item${a.is_default ? ' is-default' : ''}"
                   data-addr-id="${Number(a.id)}">

                  <div class="addr-head">
                      <b>${esc(title)}</b>
                      ${badge}
                  </div>

                  <p>
                      ${esc(a.recipient_name || '')}
                      · ${mobile}
                  </p>

                  <p>
                      ${esc(a.province || '')}،
                      ${esc(a.city || '')}،
                      ${esc(a.address || '')}
                      ${esc(postal)}
                  </p>

                  <div class="addr-actions">
                      <button type="button"
                              data-addr-action="edit"
                              data-id="${Number(a.id)}">
                          ویرایش
                      </button>

                      ${a.is_default ? '' : `
                          <button type="button"
                                  data-addr-action="default"
                                  data-id="${Number(a.id)}">
                              پیش‌فرض
                          </button>
                      `}

                      <button type="button"
                              class="addr-delete"
                              data-addr-action="delete"
                              data-id="${Number(a.id)}">
                          حذف
                      </button>
                  </div>
              </div>
          `;
      }).join('');
  }

  $('addrList')?.addEventListener('click', async function (event) {
      const btn = event.target.closest('[data-addr-action]');

      if (!btn) return;

      const action = btn.dataset.addrAction;
      const id = Number(btn.dataset.id);

      if (!id) return;

      if (action === 'edit') {
          const address = currentAddresses.find(
              a => Number(a.id) === id
          );

          if (address) openAddressForm(address);

      } else if (action === 'delete') {
          if (!confirm('آیا از حذف این آدرس مطمئن هستید؟')) {
              return;
          }

          btn.disabled = true;

          const result = await apiAddressDelete(id);

          if (result.ok) {
              showToast('آدرس حذف شد.');
              openAddresses();
          } else {
              showToast(result.message || 'حذف ناموفق بود.');
              btn.disabled = false;
          }

      } else if (action === 'default') {
          btn.disabled = true;

          const result = await apiAddressDefault(id);

          if (result.ok) {
              showToast('آدرس پیش‌فرض تغییر کرد.');
              openAddresses();
          } else {
              showToast(result.message || 'تغییر ناموفق بود.');
              btn.disabled = false;
          }
      }
  });

  $('addrBack')?.addEventListener('click', () => {
      showAccView('accMenu');
  });

  $('addrAddBtn')?.addEventListener('click', () => {
      openAddressForm(null);
  });

  /*
   * فرم حساب کاربری از شناسه‌های مستقل استفاده می‌کند.
   * شناسه‌های فرم تسویه حساب نباید در این قسمت استفاده شوند.
   */

  const accountAddressField = name => {
      return $('accAddr' + name) || $('addr' + name);
  };

  function openAddressForm(address) {
      editingAddressId = address ? address.id : null;

      const titleEl = $('addrFormTitle');
      const errorEl = accountAddressField('Err');

      if (titleEl) {
          titleEl.textContent = address
              ? 'ویرایش آدرس'
              : 'افزودن آدرس جدید';
      }

      if (errorEl) errorEl.textContent = '';

      const values = {
          Title: address?.title || '',
          RecipientName: address?.recipient_name || user?.name || '',
          RecipientMobile: address?.recipient_mobile || user?.phone || '',
          Province: address?.province || '',
          City: address?.city || '',
          PostalCode: address?.postal_code || '',
          Address: address?.address || ''
      };

      Object.entries(values).forEach(([name, value]) => {
          const field = accountAddressField(name);

          if (field) field.value = value;
      });

      const defaultField = accountAddressField('Default');

      if (defaultField) {
          defaultField.checked = address
              ? Boolean(address.is_default)
              : currentAddresses.length === 0;
      }

      showAccView('accAddressForm');
  }

  $('addrFormBack')?.addEventListener('click', () => {
      showAccView('accAddressView');
  });

  $('addrFormCancel')?.addEventListener('click', () => {
      showAccView('accAddressView');
  });

  const accountMobileField = accountAddressField('RecipientMobile');
  const accountPostalField = accountAddressField('PostalCode');

  accountMobileField?.addEventListener('input', function () {
      this.value = toEn(this.value).replace(/\D/g, '').slice(0, 11);
  });

  accountPostalField?.addEventListener('input', function () {
      this.value = toEn(this.value).replace(/\D/g, '').slice(0, 10);
  });

  $('accAddressForm')?.addEventListener('submit', async function (event) {
      event.preventDefault();

      const field = accountAddressField;

      const errorEl = field('Err');

      if (errorEl) errorEl.textContent = '';

      const payload = {
          title: field('Title')?.value.trim() || null,
          recipient_name: field('RecipientName')?.value.trim() || '',
          recipient_mobile: toEn(
              field('RecipientMobile')?.value || ''
          ).trim(),
          province: field('Province')?.value.trim() || '',
          city: field('City')?.value.trim() || '',
          postal_code: toEn(
              field('PostalCode')?.value || ''
          ).trim() || null,
          address: field('Address')?.value.trim() || '',
          is_default: Boolean(field('Default')?.checked)
      };

      function error(message) {
          if (errorEl) errorEl.textContent = message;
      }

      if (!payload.recipient_name) {
          error('نام گیرنده الزامی است.');
          return;
      }

      if (!isValidPhone(payload.recipient_mobile)) {
          error('شماره موبایل معتبر نیست.');
          return;
      }

      if (!payload.province) {
          error('استان الزامی است.');
          return;
      }

      if (!payload.city) {
          error('شهر الزامی است.');
          return;
      }

      if (!payload.address) {
          error('آدرس الزامی است.');
          return;
      }

      if (
          payload.postal_code &&
          !/^\d{10}$/.test(payload.postal_code)
      ) {
          error('کد پستی باید ۱۰ رقم باشد.');
          return;
      }

      const btn = this.querySelector('button[type="submit"]');

      setBusy(btn, true);

      try {
          const result = editingAddressId
              ? await apiAddressUpdate(editingAddressId, payload)
              : await apiAddressStore(payload);

          if (!result.ok) {
              error(result.message || 'ذخیره ناموفق بود.');
              return;
          }

          if (
              result.user &&
              result.user.name &&
              user &&
              !user.name
          ) {
              user.name = result.user.name;

              saveUser();
              updateAuthUI();
              renderAccount();
          }

          showToast(
              editingAddressId
                  ? 'آدرس ویرایش شد.'
                  : 'آدرس اضافه شد.'
          );

          editingAddressId = null;

          await openAddresses();

      } catch (error) {
          error('خطای شبکه. دوباره تلاش کنید.');
      } finally {
          setBusy(btn, false);
      }
  });

  $('logoutBtn')?.addEventListener('click', async function () {
      setBusy(this, true);

      await apiLogout();

      user = null;

      saveUser();
      updateAuthUI();

      closeModal();

      showToast('از حساب کاربری خارج شدید.');

      setBusy(this, false);
  });

  /* ---------------- KEYBOARD FOCUS ---------------- */

  document.addEventListener('keydown', function (event) {
      if (event.key !== 'Tab') return;

      const searchPanel = $('sp');

      const box = activeModal ||
          (searchPanel?.classList.contains('open')
              ? searchPanel
              : null);

      if (!box) return;

      const focusable = Array.from(
          box.querySelectorAll(
              'button:not(:disabled),a[href],input:not(:disabled),textarea:not(:disabled)'
          )
      ).filter(el => el.offsetParent !== null);

      if (!focusable.length) return;

      const first = focusable[0];
      const last = focusable[focusable.length - 1];

      if (
          !box.contains(document.activeElement) ||
          document.activeElement === box
      ) {
          event.preventDefault();
          (event.shiftKey ? last : first).focus();
      } else if (
          event.shiftKey &&
          document.activeElement === first
      ) {
          event.preventDefault();
          last.focus();
      } else if (
          !event.shiftKey &&
          document.activeElement === last
      ) {
          event.preventDefault();
          first.focus();
      }
  });

  updateAuthUI();

  /* =====================================================
     SEARCH
  ===================================================== */

  const RECENT_KEY = 'kimapet_recent_searches';

  let recent = [];

  try {
      recent = JSON.parse(
          localStorage.getItem(RECENT_KEY) || '[]'
      ) || [];
  } catch (e) {
      recent = [];
  }

  if (!Array.isArray(recent)) recent = [];

  function persistRecent() {
      try {
          localStorage.setItem(
              RECENT_KEY,
              JSON.stringify(recent)
          );
      } catch (e) {}
  }

  function saveRecent(query) {
      const q = String(query || '').trim();

      if (!q) return;

      recent = [
          q,
          ...recent.filter(item => item !== q)
      ].slice(0, 5);

      persistRecent();
  }

  function openSearch() {
      if (activeModal) closeModal();

      const panel = $('sp');

      if (!panel) return;

      if (panel.classList.contains('open')) {
          $('spInput')?.focus({ preventScroll: true });
          return;
      }

      closeNav();

      if ($('spInput')) $('spInput').value = '';

      panel.classList.add('open');
      panel.removeAttribute('inert');
      panel.setAttribute('aria-hidden', 'false');

      $('sov')?.classList.add('on');

      document.body.classList.add('lock');

      requestAnimationFrame(() => {
          $('spInput')?.focus({ preventScroll: true });
      });
  }

  function closeSearch() {
      const panel = $('sp');

      if (!panel || !panel.classList.contains('open')) return;

      panel.classList.remove('open');
      panel.setAttribute('inert', '');
      panel.setAttribute('aria-hidden', 'true');

      $('sov')?.classList.remove('on');

      if (
          !$('cart')?.classList.contains('open') &&
          !$('mov')?.classList.contains('on') &&
          !$('addrModal')?.classList.contains('open')
      ) {
          document.body.classList.remove('lock');
      }

      $('spInput')?.blur();
      $('searchBtn')?.focus({ preventScroll: true });
  }

  $('searchBtn')?.addEventListener('click', openSearch);
  $('spClose')?.addEventListener('click', closeSearch);
  $('sov')?.addEventListener('click', closeSearch);

  $('spInput')?.addEventListener('keydown', function (event) {
      if (event.key !== 'Enter') return;

      event.preventDefault();

      const q = this.value.trim();

      if (!q) return;

      saveRecent(q);

      window.location.href =
          SHOP_URL + '?q=' + encodeURIComponent(q);
  });

  /* =====================================================
     CART API
  ===================================================== */

  let cartState = {
      count: 0,
      total: 0,
      savings: 0,
      items: []
  };

  async function apiCartIndex() {
      try {
          if (!ROUTES.cartIndex) {
              return { ok: false, cart: cartState };
          }

          const res = await fetch(ROUTES.cartIndex, {
              headers: {
                  'Accept': 'application/json',
                  'X-Requested-With': 'XMLHttpRequest'
              }
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              cart: data.cart || {
                  count: 0,
                  total: 0,
                  savings: 0,
                  items: []
              }
          };
      } catch (e) {
          return { ok: false, cart: cartState };
      }
  }

  async function apiCartAdd(variantId, qty = 1) {
      try {
          const res = await fetch(ROUTES.cartAdd, {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': API.csrf
              },
              body: JSON.stringify({
                  variant_id: variantId,
                  qty: qty
              })
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              cart: data.cart,
              message: data.message || ''
          };
      } catch (e) {
          return {
              ok: false,
              message: 'خطای ارتباط با سرور.'
          };
      }
  }

  async function apiCartUpdate(variantId, qty) {
      try {
          const res = await fetch(ROUTES.cartUpdate, {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': API.csrf
              },
              body: JSON.stringify({
                  variant_id: variantId,
                  qty: qty
              })
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              cart: data.cart,
              message: data.message || ''
          };
      } catch (e) {
          return {
              ok: false,
              message: 'خطای ارتباط با سرور.'
          };
      }
  }

  async function apiCartRemove(variantId) {
      try {
          const res = await fetch(ROUTES.cartRemove, {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': API.csrf
              },
              body: JSON.stringify({
                  variant_id: variantId
              })
          });

          const data = await res.json().catch(() => ({}));

          if (data.csrf) API.csrf = data.csrf;

          return {
              ok: res.ok,
              cart: data.cart,
              message: data.message || ''
          };
      } catch (e) {
          return {
              ok: false,
              message: 'خطای ارتباط با سرور.'
          };
      }
  }

  function normalizeCart(cart) {
      return {
          count: Number(cart?.count || 0),
          total: Number(cart?.total || 0),
          savings: Number(cart?.savings || 0),
          items: Array.isArray(cart?.items) ? cart.items : []
      };
  }

  async function addProduct(variantId) {
      const vid = Number(variantId);

      if (!vid || vid <= 0) {
          showToast('شناسه محصول نامعتبر است.');
          return;
      }

      const result = await apiCartAdd(vid, 1);

      if (!result.ok || !result.cart) {
          showToast(result.message || 'خطا در افزودن به سبد خرید.');
          return;
      }

      cartState = normalizeCart(result.cart);

      renderCart();

      showToast('محصول به سبد خرید اضافه شد.');

      openCart();
  }

  async function addProductWithQty(variantId, qty) {
      const vid = Number(variantId);
      const q = Math.max(1, Number(qty) || 1);

      if (!vid) {
          showToast('شناسه محصول نامعتبر است.');
          return;
      }

      const result = await apiCartAdd(vid, q);

      if (!result.ok || !result.cart) {
          showToast(result.message || 'خطا در افزودن به سبد خرید.');
          return;
      }

      cartState = normalizeCart(result.cart);

      renderCart();

      showToast(`محصول (${q} عدد) به سبد خرید اضافه شد.`);

      openCart();
  }

  window.__addToCartWithQty = addProductWithQty;

  function renderCart() {
      const count = cartState.count;
      const total = cartState.total;
      const savings = cartState.savings;
      const items = cartState.items;

      const badge = $('bd');

      if (badge) {
          badge.textContent = fa(count);
          badge.hidden = count === 0;
      }

      $('cb')?.setAttribute(
          'aria-label',
          count
              ? `سبد خرید (${count} مورد)`
              : 'سبد خرید'
      );

      if ($('ci')) {
          if (items.length) {
              $('ci').innerHTML = items.map(item => `
                  <div class="it">
                      <div class="th">
                          <img
                              src="${esc(item.image || '')}"
                              alt="${esc(item.name)}"
                              loading="lazy"
                          >
                      </div>

                      <div class="in">
                          <h4>${esc(item.name)}</h4>

                          <div class="q">
                              <button
                                  type="button"
                                  data-vid="${Number(item.variant_id)}"
                                  data-act="-"
                                  aria-label="کم کردن"
                              >−</button>

                              <span>${fa(item.qty)}</span>

                              <button
                                  type="button"
                                  data-vid="${Number(item.variant_id)}"
                                  data-act="+"
                                  aria-label="زیاد کردن"
                              >+</button>
                          </div>
                      </div>

                      <div class="ip">
                          ${
                              Number(item.original_price) >
                              Number(item.unit_price)
                                  ? `<span class="cart-old-price">${fa(
                                      item.original_price * item.qty
                                  )}</span>`
                                  : ''
                          }

                          <span class="cart-current-price">
                              ${fa(item.line_total)}
                          </span>

                          <button
                              type="button"
                              data-vid="${Number(item.variant_id)}"
                              data-act="x"
                              aria-label="حذف"
                          >
                              <svg class="i" viewBox="0 0 24 24">
                                  <path d="m6 6 12 12M18 6 6 18"/>
                              </svg>
                          </button>
                      </div>
                  </div>
              `).join('');
          } else {
              $('ci').innerHTML = `
                  <div class="emp">
                      <svg viewBox="0 0 24 24">
                          <path d="M6 7h12l1 13H5zM9 7a3 3 0 0 1 6 0"/>
                      </svg>
                      <p>سبد خرید شما خالی است</p>
                      <a href="${SHOP_URL}">شروع خرید</a>
                  </div>
              `;
          }
      }

      if ($('cf')) $('cf').hidden = count === 0;
      if ($('tot')) $('tot').textContent = fa(total) + ' تومان';

      if ($('savingRow')) $('savingRow').hidden = savings <= 0;

      if ($('savingTotal')) {
          $('savingTotal').textContent = fa(savings) + ' تومان';
      }

      const freeBox = $('free');

      if (freeBox) {
          if (total >= freeShippingLimit) {
              freeBox.hidden = true;
          } else {
              freeBox.hidden = false;

              const remaining = freeShippingLimit - total;
              const percent = Math.min(
                  100,
                  (total / freeShippingLimit) * 100
              );

              freeBox.innerHTML = `
                  <span>
                      ${fa(remaining)} تومان دیگر تا ارسال رایگان
                  </span>
                  <i><b style="width:${percent}%"></b></i>
              `;
          }
      }
  }

  
let cartReturnFocus = null;

function openCart() {
    const cart = $('cart');
    const overlay = $('ov');

    if (!cart || !overlay) return;

    // اگر جستجو باز است، ابتدا بسته شود
    if ($('sp')?.classList.contains('open')) {
        closeSearch();
    }

    // اگر مدال دیگری باز است، ابتدا بسته شود
    if (activeModal) {
        closeModal();
    }

    if (!cart.classList.contains('open')) {
        cartReturnFocus = document.activeElement;
    }

    closeNav();

    overlay.classList.add('on');

    cart.classList.add('open');
    cart.removeAttribute('inert');
    cart.setAttribute('aria-hidden', 'false');

    document.body.classList.add('cart-open');
    document.body.classList.add('lock');

    requestAnimationFrame(() => {
        $('cx')?.focus({ preventScroll: true });
    });
}

function closeCart() {
    const cart = $('cart');
    const overlay = $('ov');

    if (!cart) return;

    cart.classList.remove('open');
    cart.setAttribute('inert', '');
    cart.setAttribute('aria-hidden', 'true');

    overlay?.classList.remove('on');

    document.body.classList.remove('cart-open');

    if (
        !activeModal &&
        !$('sp')?.classList.contains('open') &&
        !$('mov')?.classList.contains('on') &&
        !$('addrModal')?.classList.contains('open')
    ) {
        document.body.classList.remove('lock');
    }

    if (
        cartReturnFocus &&
        typeof cartReturnFocus.focus === 'function'
    ) {
        cartReturnFocus.focus({ preventScroll: true });
    }

    cartReturnFocus = null;
}


$('cb')?.addEventListener('click', openCart);

$('cx')?.addEventListener('click', closeCart);

$('ov')?.addEventListener('click', closeCart);

$('cc')?.addEventListener('click', closeCart);

// بستن سبد خرید با کلید Escape
document.addEventListener('keydown', function (event) {
    if (
        event.key === 'Escape' &&
        $('cart')?.classList.contains('open')
    ) {
        closeCart();
    }
});


  $('ci')?.addEventListener('click', async function (event) {
      const btn = event.target.closest('[data-vid][data-act]');

      if (!btn) return;

      const vid = Number(btn.dataset.vid);
      const act = btn.dataset.act;

      const item = cartState.items.find(
          i => Number(i.variant_id) === vid
      );

      if (!item) return;

      btn.disabled = true;

      let result;

      if (act === '+') {
          result = await apiCartUpdate(vid, Number(item.qty) + 1);
      } else if (act === '-') {
          result = await apiCartUpdate(
              vid,
              Math.max(0, Number(item.qty) - 1)
          );
      } else if (act === 'x') {
          result = await apiCartRemove(vid);
      }

      if (result?.ok && result.cart) {
          cartState = normalizeCart(result.cart);
          renderCart();
      } else {
          showToast(result?.message || 'به‌روزرسانی سبد خرید ناموفق بود.');
          btn.disabled = false;
      }
  });

  /* ---------------- ADD TO CART BUTTONS ---------------- */

  document.addEventListener('click', function (event) {
      const btn = event.target.closest(
          '.js-add-to-cart, .pr .add'
      );

      if (!btn) return;

      if (
          btn.id === 'addToCartBtn' &&
          window.__addToCartWithQty
      ) {
          return;
      }

      event.preventDefault();
      event.stopPropagation();

      const vid = Number(btn.dataset.variantId);

      if (!vid) {
          showToast('اطلاعات محصول نامعتبر است.');
          return;
      }

      addProduct(vid);
  });


    /* =====================================================
     CHECKOUT LOGIN - KEEP USER ON CURRENT PAGE
     مهمان در همان صفحه مدال ورود را مشاهده می‌کند.
     بعد از ورود موفق، به صفحه تسویه حساب منتقل می‌شود.
  ===================================================== */

  document.addEventListener('click', function (event) {

    const checkoutLink = event.target.closest('a[href]');

    if (!checkoutLink) return;

    let targetUrl;

    try {
        targetUrl = new URL(
            checkoutLink.href,
            window.location.origin
        );
    } catch (error) {
        return;
    }

    // فقط لینک صفحه تسویه حساب
    if (
        targetUrl.origin !== window.location.origin ||
        !/^\/checkout\/?$/.test(targetUrl.pathname)
    ) {
        return;
    }

    // کاربر وارد شده است؛ رفتار عادی لینک حفظ شود.
    if (user) return;

    // جلوگیری از رفتن به صفحه checkout
    event.preventDefault();
    event.stopPropagation();

    // مقصد بعد از ورود موفق
    loginRedirect = '/checkout';

    try {
        sessionStorage.setItem(
            REDIRECT_KEY,
            '/checkout'
        );
    } catch (error) {}

    // بستن سایدبار سبد خرید
    closeCart();

    // بررسی وجود مدال ورود در صفحه
    if (!exists('loginModal')) {
        showToast('مدال ورود در این صفحه وجود ندارد.');
        return;
    }

    // باز کردن مدال ورود
    openLogin();

    showToast('برای ادامه خرید ابتدا وارد شوید.');

});

  /* =====================================================
     LOGIN REDIRECT
  ===================================================== */

  (function checkRequireLogin() {
      const url = new URL(window.location.href);

      if (url.searchParams.get('require_login') !== '1') {
          return;
      }

      const requestedRedirect = safeRelativePath(
          url.searchParams.get('redirect')
      );

      if (requestedRedirect) {
          loginRedirect = requestedRedirect;

          try {
              sessionStorage.setItem(
                  REDIRECT_KEY,
                  requestedRedirect
              );
          } catch (e) {}
      }

      url.searchParams.delete('require_login');
      url.searchParams.delete('redirect');

      window.history.replaceState(
          {},
          '',
          url.pathname + url.search + url.hash
      );

      if (!user) {
          setTimeout(() => {
              openLogin();
              showToast('برای ادامه خرید ابتدا وارد شوید.');
          }, 300);
      } else if (loginRedirect) {
          const destination = loginRedirect;

          try {
              sessionStorage.removeItem(REDIRECT_KEY);
          } catch (e) {}

          loginRedirect = null;

          window.location.assign(destination);
      }
  })();

  /* =====================================================
     INITIAL CART
  ===================================================== */

  (async function initCart() {
      const result = await apiCartIndex();

      if (result.ok) {
          cartState = normalizeCart(result.cart);
          renderCart();
      }
  })();

})();
