@extends('site.layouts.app')
@section('title', 'پرداخت ناموفق | Kima Pet')

@section('content')
<main class="wrap">
  <section style="padding:60px 0;text-align:center">
    <div style="width:80px;height:80px;margin:0 auto 20px;display:grid;place-items:center;border-radius:50%;background:#FDE8E8;color:#C54B54">
      <svg viewBox="0 0 24 24" style="width:40px;height:40px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round">
        <path d="m6 6 12 12M18 6 6 18"/>
      </svg>
    </div>

    <h1 style="font-size:22px;font-weight:900">پرداخت ناموفق بود</h1>
    <p style="color:var(--mut);font-size:13px;margin-top:8px">
      سفارش <b dir="ltr">{{ $order->order_number }}</b> ثبت شده اما پرداخت انجام نشد.
    </p>

    <div style="max-width:420px;margin:20px auto 0;border:1px solid var(--line);border-radius:14px;background:#fff;overflow:hidden">
      <div style="display:flex;justify-content:space-between;padding:12px 16px;font-size:13px">
        <span style="color:var(--mut)">مبلغ سفارش</span>
        <b>{{ number_format((int) $order->total_amount) }} تومان</b>
      </div>
      <div style="display:flex;justify-content:space-between;padding:12px 16px;font-size:13px;border-top:1px solid var(--line)">
        <span style="color:var(--mut)">وضعیت پرداخت</span>
        <b style="color:#C54B54">{{ $order->payment_status_label }}</b>
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:center;margin-top:24px;flex-wrap:wrap">
      <a href="{{ route('site.checkout.index') }}" class="view-all" style="border:0;text-decoration:none">
        تلاش مجدد برای پرداخت
      </a>
      <a href="{{ route('site.home') }}" class="view-all" style="border:0;text-decoration:none;background:var(--acc2)">
        بازگشت به فروشگاه
      </a>
    </div>
  </section>
</main>
@endsection