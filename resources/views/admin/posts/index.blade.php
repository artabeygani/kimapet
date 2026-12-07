
@extends('admin.layouts.app')

@section('title', 'مدیریت مقالات')
@section('header', 'مدیریت وبلاگ')

@section('content')

<div class="posts-page">

    <div class="posts-header">
        <div>
            <h2>مقالات وبلاگ</h2>
            <p>مدیریت محتوا، مقالات و مطالب آموزشی فروشگاه</p>
        </div>

        <a href="{{ route('admin.posts.create') }}" class="post-primary-btn">
            + افزودن مقاله جدید
        </a>
    </div>

    <div class="post-stats">
        <div class="post-stat">
            <span>همه مقالات</span>
            <strong>{{ number_format($stats['all']) }}</strong>
        </div>
        <div class="post-stat">
            <span>منتشر شده</span>
            <strong>{{ number_format($stats['published']) }}</strong>
        </div>
        <div class="post-stat">
            <span>پیش‌نویس</span>
            <strong>{{ number_format($stats['draft']) }}</strong>
        </div>
        <div class="post-stat">
            <span>زمان‌بندی شده</span>
            <strong>{{ number_format($stats['scheduled']) }}</strong>
        </div>
    </div>

    @if(session('success'))
        <div class="post-alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="post-alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="posts-box">

        <form method="GET" action="{{ route('admin.posts.index') }}" class="post-filters">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="جستجوی عنوان یا آدرس مقاله...">

            <select name="status">
                <option value="">همه وضعیت‌ها</option>
                <option value="published" @selected(request('status') === 'published')>منتشر شده</option>
                <option value="draft" @selected(request('status') === 'draft')>پیش‌نویس</option>
                <option value="scheduled" @selected(request('status') === 'scheduled')>زمان‌بندی شده</option>
            </select>

            <select name="category_id">
                <option value="">همه دسته‌بندی‌ها</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected((string) request('category_id') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit">اعمال فیلتر</button>

            @if(request()->hasAny(['search', 'status', 'category_id']))
                <a href="{{ route('admin.posts.index') }}">پاک کردن</a>
            @endif

        </form>

        <div class="posts-table-wrap">
            <table class="posts-table">
                <thead>
                    <tr>
                        <th>مقاله</th>
                        <th>دسته‌بندی</th>
                        <th>وضعیت</th>
                        <th>بازدید</th>
                        <th>تاریخ انتشار</th>
                        <th>عملیات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($posts as $post)
                        <tr>
                            <td>
                                <div class="post-title-cell">
                                    @if($post->featured_image)
                                        <img src="{{ asset('storage/' . $post->featured_image) }}"
                                             alt="{{ $post->image_alt ?: $post->title }}">
                                    @else
                                        <div class="post-no-image">▧</div>
                                    @endif

                                    <div>
                                        <strong>{{ $post->title }}</strong>
                                        <small>{{ $post->slug }}</small>
                                        @if($post->is_featured)
                                            <span class="featured-label">مقاله ویژه</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="post-categories">
                                    @forelse($post->categories as $category)
                                        <span>{{ $category->name }}</span>
                                    @empty
                                        <small>بدون دسته</small>
                                    @endforelse
                                </div>
                            </td>

                            <td>
                                @if($post->status === 'published')
                                    <span class="status-label published">منتشر شده</span>
                                @elseif($post->status === 'scheduled')
                                    <span class="status-label scheduled">زمان‌بندی شده</span>
                                @else
                                    <span class="status-label draft">پیش‌نویس</span>
                                @endif
                            </td>

                            <td>{{ number_format($post->views_count) }}</td>

                            <td>
                                {{ $post->published_at
                                    ? \Morilog\Jalali\Jalalian::fromDateTime($post->published_at)->format('Y/m/d H:i')
                                    : '—' }}
                            </td>

                            <td>
                                <div class="post-row-actions">
                                    <a href="{{ route('admin.posts.edit', $post) }}">ویرایش</a>

                                    <form action="{{ route('admin.posts.destroy', $post) }}"
                                          method="POST"
                                          onsubmit="return confirm('مقاله حذف شود؟ این عملیات قابل بازگشت نیست.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="posts-empty">
                                    <strong>هنوز مقاله‌ای ثبت نشده است</strong>
                                    <p>اولین مقاله وبلاگ پینوپت را ایجاد کنید.</p>
                                    <a href="{{ route('admin.posts.create') }}">ایجاد مقاله</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="posts-pagination">
            {{ $posts->links() }}
        </div>

    </div>
</div>

<style>
.posts-page{direction:rtl;color:#233b62}
.posts-header{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:22px}
.posts-header h2{font-size:21px;margin:0 0 7px;font-weight:800}
.posts-header p{font-size:13px;color:#8b95a6;margin:0}
.post-primary-btn{background:#f05a28;color:#fff;text-decoration:none;padding:12px 18px;border-radius:9px;font-size:13px;font-weight:700}
.post-primary-btn:hover{background:#d94a1f;color:#fff}
.post-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:13px;margin-bottom:20px}
.post-stat{background:#fff;border:1px solid #edf0f5;border-radius:12px;padding:17px}
.post-stat span{display:block;color:#8994a5;font-size:12px;margin-bottom:8px}
.post-stat strong{font-size:22px}
.posts-box{background:#fff;border:1px solid #edf0f5;border-radius:13px;padding:20px}
.post-alert{padding:13px 16px;border-radius:9px;margin-bottom:17px;font-size:13px}
.post-alert.success{background:#eaf8f0;color:#198754}
.post-alert.error{background:#fff0f0;color:#c33}
.post-filters{display:flex;gap:9px;margin-bottom:20px;flex-wrap:wrap}
.post-filters input,.post-filters select{height:42px;border:1px solid #e5eaf1;border-radius:8px;padding:0 12px;font-family:inherit;font-size:12px;background:#fff;color:#52617a}
.post-filters input{flex:1;min-width:190px}
.post-filters button{border:0;background:#233b62;color:#fff;border-radius:8px;padding:0 17px;font-family:inherit;cursor:pointer}
.post-filters a{align-self:center;color:#f05a28;text-decoration:none;font-size:12px}
.posts-table-wrap{overflow-x:auto}
.posts-table{width:100%;border-collapse:collapse;white-space:nowrap}
.posts-table th{background:#f8f9fc;color:#7d899c;font-size:11px;font-weight:700;padding:13px;text-align:right}
.posts-table td{border-bottom:1px solid #f0f2f6;padding:13px;font-size:12px;vertical-align:middle}
.post-title-cell{display:flex;align-items:center;gap:11px;min-width:230px}
.post-title-cell img,.post-no-image{width:53px;height:48px;object-fit:cover;border-radius:8px;background:#f2f4f8}
.post-no-image{display:grid;place-items:center;color:#aab3c0;font-size:23px}
.post-title-cell strong{display:block;max-width:240px;overflow:hidden;text-overflow:ellipsis}
.post-title-cell small{display:block;color:#9ba4b2;font-size:10px;margin-top:5px}
.featured-label{display:inline-block;background:#fff2e9;color:#ed6a32;border-radius:5px;padding:3px 6px;font-size:9px;margin-top:5px}
.post-categories{display:flex;gap:5px;flex-wrap:wrap;max-width:190px;white-space:normal}
.post-categories span{background:#f1f4f9;color:#60718c;padding:5px 7px;border-radius:5px;font-size:10px}
.status-label{display:inline-block;padding:6px 9px;border-radius:6px;font-size:10px}
.status-label.published{background:#e9f8ef;color:#208453}
.status-label.draft{background:#f0f2f5;color:#68778b}
.status-label.scheduled{background:#fff5e5;color:#bd8124}
.post-row-actions{display:flex;align-items:center;gap:12px}
.post-row-actions a{color:#315d9d;text-decoration:none}
.post-row-actions button{border:0;background:transparent;color:#dc5555;font-family:inherit;cursor:pointer;font-size:12px}
.posts-empty{text-align:center;padding:45px 10px}
.posts-empty strong{font-size:15px}
.posts-empty p{font-size:12px;color:#909bad}
.posts-empty a{display:inline-block;margin-top:8px;color:#f05a28;text-decoration:none}
.posts-pagination{margin-top:20px}
@media(max-width:800px){.post-stats{grid-template-columns:repeat(2,1fr)}.posts-header{align-items:flex-start;flex-direction:column}}
</style>

@endsection
