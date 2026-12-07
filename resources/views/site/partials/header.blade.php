<header>
    <a class="logo" href="{{ route('site.home') }}" aria-label="صفحه اصلی Kima Pet">
        <img 
            src="{{ asset('assets/images/logo-kimapet.png') }}"
            alt="Kima Pet"
            class="logo-img"
        >
    </a>
  
    <nav id="nav" aria-label="منوی اصلی">
      <a href="{{ route('site.home') }}#cats">دسته‌بندی‌ها</a>
      <a href="{{ route('site.home') }}#products">محصولات</a>
      <a href="{{ route('site.home') }}#repair">خدمات</a>
      <a href="{{ route('site.home') }}#blog">مجله پت</a>
    </nav>
  
    <div class="acts">
      <button id="searchBtn" aria-label="جستجوی محصولات">
        <svg class="i" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      </button>
      <button id="accountBtn" aria-label="ورود یا ثبت‌نام" aria-haspopup="dialog">
        <svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
        <span class="av" id="accAv" hidden></span>
      </button>
      <button id="cb" aria-label="سبد خرید">
        <svg class="i" viewBox="0 0 24 24"><path d="M6 7h12l1 13H5zM9 7a3 3 0 0 1 6 0"/></svg>
        <em id="bd" hidden>۰</em>
      </button>
      <button class="burger" id="bg" aria-label="باز کردن منو" aria-expanded="false">
        <svg class="i" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
      </button>
    </div>
  </header>