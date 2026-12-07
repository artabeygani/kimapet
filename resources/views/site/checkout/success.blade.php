@extends('site.layouts.app')
@section('title', 'پرداخت موفق | Kima Pet')

@section('content')
<main class="wrap">
  <section style="padding:60px 0;text-align:center">
    <div style="width:80px;height:80px;margin:0 auto 20px;display:grid;place-items:center;border-radius:50%;background:#E8F5EE;color:#22A06B">
      <svg viewBox="0 0 24 24" style="width:40px;height:40px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round">
        <path d="m20 6-11 11-5-5"/>
      </svg>
    </div>

    <h1 style="font-size:22px;font-weight:900">سفارش شما با موفقیت ثبت شد</h1>

    <div style="max-width:420px;margin:20px auto 0;border:1px solid var(--line);border-radius:14px;background:#fff;overflow:hidden">
      <div style="display:flex;justify-content:space-between;padding:12px 16px;font-size:13px">
        <span style="color:var(--mut)">شماره سفارش</span>
        <b dir="ltr">{{ $order->order_number }}</b>
      </div>
      <div style="display:flex;justify-content:space-between;padding:12px 16px;font-size:13px;border-top:1px solid var(--line)">
        <span style="color:var(--mut)">مبلغ</span>
        <b>{{ number_format((int) $order->total_amount) }} تومان</b>
      </div>
      <div style="display:flex;justify-content:space-between;padding:12px 16px;font-size:13px;border-top:1px solid var(--line)">
        <span style="color:var(--mut)">وضعیت پرداخت</span>
        <b style="color:#22A06B">{{ $order->payment_status_label }}</b>
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:center;margin-top:24px;flex-wrap:wrap">
      <a href="{{ route('site.home') }}" class="view-all" style="border:0;text-decoration:none">
        بازگشت به فروشگاه
      </a>
      <a href="{{ route('site.products.index') }}" class="view-all" style="border:0;text-decoration:none;background:var(--orange)">
        ادامه خرید
      </a>
    </div>
  </section>
</main>
@endsection