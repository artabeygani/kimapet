<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductReviewController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return redirect()
                ->route('site.products.show', $product->slug)
                ->with('error', 'برای ثبت نظر ابتدا وارد حساب کاربری خود شوید.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:5000'],
        ], [
            'rating.required' => 'لطفاً امتیاز خود را انتخاب کنید.',
            'rating.integer' => 'امتیاز انتخاب‌شده معتبر نیست.',
            'rating.min' => 'حداقل امتیاز ۱ است.',
            'rating.max' => 'حداکثر امتیاز ۵ است.',
            'comment.required' => 'متن نظر را وارد کنید.',
            'comment.min' => 'نظر باید حداقل ۵ کاراکتر باشد.',
            'comment.max' => 'متن نظر نمی‌تواند بیشتر از ۵۰۰۰ کاراکتر باشد.',
        ]);

        $alreadyReviewed = ProductReview::query()
            ->where('product_id', $product->id)
            ->where('customer_id', $customer->id)
            ->exists();

        if ($alreadyReviewed) {
            return redirect()
                ->route('site.products.show', $product->slug)
                ->with('error', 'شما قبلاً برای این محصول نظر ثبت کرده‌اید.')
                ->withFragment('kppReviews');
        }

        ProductReview::create([
            'product_id' => $product->id,
            'customer_id' => $customer->id,
            'rating' => $validated['rating'],
            'comment' => trim($validated['comment']),
            'status' => 'pending',
        ]);

        return redirect()
            ->route('site.products.show', $product->slug)
            ->with('success', 'نظر شما با موفقیت ثبت شد و پس از بررسی نمایش داده می‌شود.')
            ->withFragment('kppReviews');
    }
}
