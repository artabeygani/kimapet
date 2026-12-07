<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('categories')->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('post_categories.id', $request->category_id);
            });
        }

        $posts = $query->paginate(15)->withQueryString();

        $categories = PostCategory::orderBy('name')->get();

        $stats = [
            'all' => Post::count(),
            'published' => Post::where('status', 'published')->count(),
            'draft' => Post::where('status', 'draft')->count(),
            'scheduled' => Post::where('status', 'scheduled')->count(),
        ];

        return view('admin.posts.index', compact(
            'posts',
            'categories',
            'stats'
        ));
    }

    public function create()
    {
        $categories = PostCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePost($request);

        DB::transaction(function () use ($validated) {

            $categoryIds = $validated['categories'] ?? [];

            unset($validated['categories']);

            $validated['slug'] = $this->makeUniqueSlug(
                $validated['slug'] ?: $validated['title']
            );

            $validated['published_at'] = $this->resolvePublishedAt(
                $validated['status'],
                $validated['published_at'] ?? null
            );

            $validated['is_featured'] = $validated['is_featured'] ?? false;

            $post = Post::create($validated);

            $post->categories()->sync($categoryIds);
        });

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'مقاله با موفقیت ایجاد شد.');
    }

    public function edit(Post $post)
    {
        $post->load('categories');

        $categories = PostCategory::orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.posts.edit', compact(
            'post',
            'categories'
        ));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $this->validatePost($request, $post);

        DB::transaction(function () use ($validated, $post) {

            $categoryIds = $validated['categories'] ?? [];

            unset($validated['categories']);

            $validated['slug'] = $this->makeUniqueSlug(
                $validated['slug'] ?: $validated['title'],
                $post->id
            );

            $validated['published_at'] = $this->resolvePublishedAt(
                $validated['status'],
                $validated['published_at'] ?? null
            );

            $validated['is_featured'] = $validated['is_featured'] ?? false;

            $post->update($validated);

            $post->categories()->sync($categoryIds);
        });

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'مقاله با موفقیت ویرایش شد.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'مقاله با موفقیت حذف شد.');
    }

    private function validatePost(Request $request, ?Post $post = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('posts', 'slug')->ignore($post?->id),
            ],

            'excerpt' => ['nullable', 'string', 'max:1000'],

            'content' => ['required', 'string'],

            'featured_image' => ['nullable', 'string', 'max:1000'],

            'image_alt' => ['nullable', 'string', 'max:255'],

            'status' => [
                'required',
                Rule::in(['draft', 'published', 'scheduled']),
            ],

            'is_featured' => ['nullable', 'boolean'],

            'published_at' => [
                'nullable',
                'date',
                Rule::requiredIf($request->input('status') === 'scheduled'),
                $request->input('status') === 'scheduled' ? 'after:now' : 'sometimes',
            ],

            'author_name' => ['nullable', 'string', 'max:150'],

            'meta_title' => ['nullable', 'string', 'max:255'],

            'meta_description' => ['nullable', 'string', 'max:320'],

            'focus_keyword' => ['nullable', 'string', 'max:255'],

            'categories' => ['nullable', 'array'],

            'categories.*' => [
                'integer',
                'exists:post_categories,id',
            ],
        ], [
            'title.required' => 'عنوان مقاله را وارد کنید.',
            'content.required' => 'متن مقاله نمی‌تواند خالی باشد.',
            'slug.unique' => 'این آدرس قبلاً برای مقاله دیگری استفاده شده است.',
            'status.required' => 'وضعیت مقاله را مشخص کنید.',
            'published_at.required' => 'برای مقاله زمان‌بندی‌شده، تاریخ انتشار لازم است.',
            'published_at.after' => 'تاریخ انتشار باید در آینده باشد.',
            'categories.*.exists' => 'یکی از دسته‌بندی‌های انتخاب‌شده معتبر نیست.',
        ]);
    }

    private function resolvePublishedAt(string $status, ?string $publishedAt): ?Carbon
    {
        if ($status === 'draft') {
            return null;
        }

        if ($status === 'published') {
            return $publishedAt
                ? Carbon::parse($publishedAt)
                : now();
        }

        return $publishedAt ? Carbon::parse($publishedAt) : null;
    }

    private function makeUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $slug = Str::slug($value);

        if ($slug === '') {
            $slug = 'post-' . Str::lower(Str::random(8));
        }

        $originalSlug = $slug;
        $counter = 2;

        while (
            Post::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }



public function picker(Request $request)
{
    $query = Media::where('mime_type', 'like', 'image/%')
        ->latest();

    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('alt_text', 'like', "%{$search}%")
                ->orWhere('file_name', 'like', "%{$search}%");
        });
    }

    $media = $query->paginate(30);

    return response()->json([
        'data' => $media->getCollection()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'url' => $item->url,
                'alt' => $item->alt_text,
                'size' => $item->size_for_humans,
            ];
        }),
        'current_page' => $media->currentPage(),
        'last_page' => $media->lastPage(),
    ]);
}

public function uploadFromEditor(Request $request)
{
    $request->validate([
        'file' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp,gif',
            'max:5120',
        ],
    ], [
        'file.required' => 'تصویری انتخاب نشده است.',
        'file.image' => 'فایل باید تصویر باشد.',
        'file.mimes' => 'فرمت تصویر معتبر نیست.',
        'file.max' => 'حجم تصویر نباید بیشتر از ۵ مگابایت باشد.',
    ]);

    $file = $request->file('file');
    $extension = strtolower($file->extension() ?: 'jpg');
    $fileName = \Illuminate\Support\Str::uuid() . '.' . $extension;
    $directory = 'media/' . now()->format('Y/m');

    $path = $file->storeAs($directory, $fileName, 'public');

    if (!$path) {
        return response()->json([
            'message' => 'ذخیره تصویر انجام نشد.',
        ], 500);
    }

    try {
        $media = Media::create([
            'name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => $fileName,
            'path' => $path,
            'disk' => 'public',
            'mime_type' => $file->getMimeType(),
            'extension' => $extension,
            'size' => $file->getSize(),
            'uploaded_by' => auth()->id(),
        ]);
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
        report($e);

        return response()->json([
            'message' => 'ثبت اطلاعات تصویر انجام نشد.',
        ], 500);
    }

    return response()->json([
        'message' => 'تصویر با موفقیت آپلود شد.',
        'data' => [
            'id' => $media->id,
            'url' => $media->url,
            'name' => $media->name,
            'alt' => $media->alt_text,
        ],
    ]);
}

}
