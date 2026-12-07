<div class="modal" id="accountModal" role="dialog" aria-modal="true" aria-labelledby="accTitle" aria-hidden="true" tabindex="-1" inert>
    <button type="button" class="m-x" data-close aria-label="بستن"><svg class="i" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
    <div class="m-body">
  
      {{-- ═══════════ VIEW: Menu ═══════════ --}}
      <div class="step" id="accMenu">
        <div class="acc-head">
          <div class="acc-av" id="accAvatar">🐾</div>
          <div>
            <h3 id="accTitle">کاربر Kima Pet</h3>
            <p><span dir="ltr" id="accPhone"></span></p>
          </div>
        </div>
  
        <div class="acc-info">
          <div><span>نام و نام خانوادگی</span><b id="accName">ثبت نشده</b></div>
          <div><span>ایمیل</span><b id="accEmail">ثبت نشده</b></div>
          <div><span>عضویت از</span><b id="accJoined">—</b></div>
        </div>
  
        <nav class="acc-menu" aria-label="منوی حساب کاربری">
            <a class="acc-item" href="{{ route('auth.orders.index') }}">
                <span class="ai">
                    <svg class="i" viewBox="0 0 24 24">
                        <path d="M4 7l8-4 8 4v10l-8 4-8-4zM4 7l8 4 8-4M12 11v10"/>
                    </svg>
                </span>
                سفارش‌های من
                <svg class="i go" viewBox="0 0 24 24">
                    <path d="m15 6-6 6 6 6"/>
                </svg>
            </a>
          <a class="acc-item" href="#" data-acc="علاقه‌مندی‌ها">
            <span class="ai"><svg class="i" viewBox="0 0 24 24"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg></span>
            علاقه‌مندی‌ها
            <svg class="i go" viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg>
          </a>
          <a class="acc-item" href="#" data-acc="پت‌های من">
            <span class="ai"><svg viewBox="0 0 64 64" style="width:19px;height:19px;fill:currentColor"><use href="#paw"></use></svg></span>
            پت‌های من
            <svg class="i go" viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg>
          </a>
          <a class="acc-item" href="#" data-acc="آدرس‌های من" id="accAddressesBtn">
            <span class="ai"><svg class="i" viewBox="0 0 24 24"><path d="M12 21s7-6 7-11a7 7 0 1 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
            آدرس‌های من
            <svg class="i go" viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg>
          </a>
          <a class="acc-item" href="#" data-acc="پشتیبانی و تیکت‌ها">
            <span class="ai"><svg class="i" viewBox="0 0 24 24"><path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 20.5l1.5-5.4A8.5 8.5 0 1 1 21 11.5z"/></svg></span>
            پشتیبانی و تیکت‌ها
            <svg class="i go" viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg>
          </a>
          <button type="button" class="acc-item" id="accEditBtn">
            <span class="ai"><svg class="i" viewBox="0 0 24 24"><path d="M4 20h4l10-10-4-4L4 16zM13 7l4 4"/></svg></span>
            ویرایش اطلاعات حساب
            <svg class="i go" viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg>
          </button>
        </nav>
  
        <button type="button" class="m-out" id="logoutBtn">
          <svg class="i" viewBox="0 0 24 24"><path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/></svg> خروج از حساب
        </button>
      </div>
  
      {{-- ═══════════ VIEW: Edit Profile ═══════════ --}}
      <form class="step" id="accEditView" novalidate hidden>
        <button type="button" class="m-back" id="editBack">
          <svg class="i" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg> بازگشت
        </button>
        <h3>ویرایش اطلاعات حساب</h3>
  
        <div class="fld">
          <label for="editName">نام و نام خانوادگی</label>
          <div class="field-box rtl"><input id="editName" type="text" autocomplete="name" placeholder="مثلاً: سارا احمدی" maxlength="60"></div>
        </div>
        <div class="fld" style="margin-top:12px">
          <label for="editEmail">ایمیل (اختیاری)</label>
          <div class="field-box"><input id="editEmail" type="email" autocomplete="email" placeholder="you@example.com" maxlength="80"></div>
          <div class="f-err" id="editErr" role="alert"></div>
        </div>
  
        <div class="edit-actions">
          <button class="m-btn" type="submit">ذخیره</button>
          <button class="m-btn ghost" type="button" id="editCancel">انصراف</button>
        </div>
      </form>
  
      {{-- ═══════════ VIEW: Addresses List ═══════════ --}}
      <div class="step" id="accAddressView" hidden>
        <button type="button" class="m-back" id="addrBack">
          <svg class="i" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg> بازگشت
        </button>
        <h3>آدرس‌های من</h3>
  
        <div id="addrList" style="margin-top:16px"></div>
  
        <button type="button" class="m-btn" id="addrAddBtn" style="margin-top:12px">
          <svg class="i" viewBox="0 0 24 24" style="width:18px;height:18px"><path d="M12 5v14M5 12h14"/></svg>
          افزودن آدرس جدید
        </button>
      </div>
  
      {{-- ═══════════ VIEW: Address Form ═══════════ --}}
      <form class="step" id="accAddressForm" novalidate hidden>
        <button type="button" class="m-back" id="addrFormBack">
          <svg class="i" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg> بازگشت
        </button>
        <h3 id="addrFormTitle">افزودن آدرس جدید</h3>
  
        <div class="fld">
          <label for="addrTitle">عنوان (اختیاری)</label>
          <div class="field-box rtl"><input id="addrTitle" type="text" maxlength="50" placeholder="مثلاً: خانه، محل کار"></div>
        </div>
  
        <div class="fld">
          <label for="addrRecipientName">نام گیرنده</label>
          <div class="field-box rtl"><input id="addrRecipientName" type="text" maxlength="100" autocomplete="name"></div>
        </div>
  
        <div class="fld">
          <label for="addrRecipientMobile">شماره موبایل گیرنده</label>
          <div class="field-box"><input id="addrRecipientMobile" type="tel" inputmode="numeric" maxlength="11" placeholder="09xxxxxxxxx" autocomplete="tel"></div>
        </div>
  
        <div class="fld">
          <label for="addrProvince">استان</label>
          <div class="field-box rtl">
            <input id="addrProvince" list="irProvinces" type="text" maxlength="50" placeholder="انتخاب یا تایپ کنید">
            <datalist id="irProvinces">
              <option value="تهران"></option><option value="البرز"></option><option value="اصفهان"></option>
              <option value="فارس"></option><option value="خراسان رضوی"></option><option value="آذربایجان شرقی"></option>
              <option value="آذربایجان غربی"></option><option value="خوزستان"></option><option value="مازندران"></option>
              <option value="گیلان"></option><option value="کرمان"></option><option value="کرمانشاه"></option>
              <option value="قم"></option><option value="یزد"></option><option value="مرکزی"></option>
              <option value="همدان"></option><option value="لرستان"></option><option value="گلستان"></option>
              <option value="اردبیل"></option><option value="بوشهر"></option><option value="زنجان"></option>
              <option value="سمنان"></option><option value="قزوین"></option><option value="سیستان و بلوچستان"></option>
              <option value="کردستان"></option><option value="کهگیلویه و بویراحمد"></option>
              <option value="چهارمحال و بختیاری"></option><option value="خراسان شمالی"></option>
              <option value="خراسان جنوبی"></option><option value="ایلام"></option><option value="هرمزگان"></option>
            </datalist>
          </div>
        </div>
  
        <div class="fld">
          <label for="addrCity">شهر</label>
          <div class="field-box rtl"><input id="addrCity" type="text" maxlength="50"></div>
        </div>
  
        <div class="fld">
          <label for="addrPostalCode">کد پستی (اختیاری)</label>
          <div class="field-box"><input id="addrPostalCode" type="text" inputmode="numeric" maxlength="10"></div>
        </div>
  
        <div class="fld">
          <label for="addrAddress">آدرس کامل</label>
          <div class="field-box textarea-box rtl">
            <textarea id="addrAddress" rows="3" maxlength="500"></textarea>
          </div>
        </div>
  
        <label class="addr-default-toggle">
          <input type="checkbox" id="addrDefault">
          <span>آدرس پیش‌فرض باشد</span>
        </label>
  
        <div class="f-err center" id="addrErr" role="alert"></div>
  
        <div class="edit-actions">
          <button class="m-btn" type="submit">ذخیره آدرس</button>
          <button class="m-btn ghost" type="button" id="addrFormCancel">انصراف</button>
        </div>
      </form>
  
    </div>
  </div>