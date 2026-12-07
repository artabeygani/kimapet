<div class="modal" id="loginModal" role="dialog" aria-modal="true" aria-labelledby="loginTitle" aria-hidden="true" tabindex="-1" inert>
    <button type="button" class="m-x" data-close aria-label="بستن"><svg class="i" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
    <div class="m-body">
      <div class="m-ico"><svg viewBox="0 0 64 64"><use href="#paw"></use></svg></div>
  
      <form class="step" id="stepPhone" novalidate>
        <h3 id="loginTitle">ورود یا ثبت‌نام</h3>
        <p class="m-sub">شماره موبایل خود را وارد کنید تا کد تایید برایتان پیامک شود.</p>
  
        <div class="fld">
          <label for="phoneInput">شماره موبایل</label>
          <div class="field-box" id="phoneBox">
            <svg class="i" viewBox="0 0 24 24"><rect x="7" y="2.5" width="10" height="19" rx="2.5"/><path d="M11 18.5h2"/></svg>
            <input id="phoneInput" type="tel" inputmode="numeric" autocomplete="tel" placeholder="09123456789" maxlength="16" aria-describedby="phoneErr">
          </div>
          <div class="f-err" id="phoneErr" role="alert"></div>
        </div>
  
        <button class="m-btn" id="sendOtp" type="submit">دریافت کد تایید</button>
        <p class="m-note">با ورود به Kima Pet، <a href="{{ url('/terms') }}">قوانین و مقررات</a> را می‌پذیرید.</p>
      </form>
  
      <form class="step" id="stepOtp" novalidate hidden>
        <button type="button" class="m-back" id="otpBack">
          <svg class="i" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg> ویرایش شماره
        </button>
        <h3>کد تایید را وارد کنید</h3>
        <p class="m-sub">کد ۵ رقمی ارسال‌شده به <b dir="ltr" id="otpPhone"></b> را وارد کنید.</p>
  
        <div class="otp" id="otpBoxes" role="group" aria-label="کد تایید">
          <input type="text" inputmode="numeric" autocomplete="one-time-code" aria-label="رقم اول">
          <input type="text" inputmode="numeric" autocomplete="off" aria-label="رقم دوم">
          <input type="text" inputmode="numeric" autocomplete="off" aria-label="رقم سوم">
          <input type="text" inputmode="numeric" autocomplete="off" aria-label="رقم چهارم">
          <input type="text" inputmode="numeric" autocomplete="off" aria-label="رقم پنجم">
        </div>
        <div class="f-err center" id="otpErr" role="alert"></div>
  
        <div class="otp-meta">
          <span id="otpTimer"></span>
          <button type="button" id="otpResend" hidden>ارسال مجدد کد</button>
        </div>
  
        <button class="m-btn" id="verifyOtp" type="submit">تایید و ورود</button>
      </form>
    </div>
  </div>