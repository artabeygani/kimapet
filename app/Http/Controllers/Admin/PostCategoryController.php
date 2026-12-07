<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = PostCategory::query()->withCount('posts');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $categories = $query->orderBy('sort_order')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalCategories = PostCategory::count();
        $activeCategories = PostCategory::where('is_active', true)->count();
        $inactiveCategories = PostCategory::where('is_active', false)->count();

        return view('admin.post-categories.index', compact(
            'categories',
            'totalCategories',
            'activeCategories',
            'inactiveCategories'
        ));
    }

    public function create()
    {
        return view('admin.post-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateCategory($request);

        $validated['slug'] = $this->makeUniqueSlug($validated['slug'] ?: $validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        PostCategory::create($validated);

        return redirect()
            ->route('admin.post-categories.index')
            ->with('success', 'دسته‌بندی با موفقیت ایجاد شد.');
    }

    public function edit(PostCategory $postCategory)
    {
        return view('admin.post-categories.edit', compact('postCategory'));
    }

    public function update(Request $request, PostCategory $postCategory)
    {
        $validated = $this->validateCategory($request, $postCategory);

        $validated['slug'] = $this->makeUniqueSlug(
            $validated['slug'] ?: $validated['name'],
            $postCategory->id
        );

        $validated['is_active'] = $request->boolean('is_active');

        $postCategory->update($validated);

        return redirect()
            ->route('admin.post-categories.index')
            ->with('success', 'دسته‌بندی با موفقیت ویرایش شد.');
    }

    public function destroy(PostCategory $postCategory)
    {
        if ($postCategory->posts()->exists()) {
            return back()->with('error', 'این دسته‌بندی دارای نوشته است و قابل حذف نیست.');
        }

        $postCategory->delete();

        return back()->with('success', 'دسته‌بندی حذف شد.');
    }

    public function toggleStatus(PostCategory $postCategory)
    {
        $postCategory->update([
            'is_active' => !$postCategory->is_active,
        ]);

        return back()->with('success', 'وضعیت دسته‌بندی تغییر کرد.');
    }

    private function validateCategory(Request $request, ?PostCategory $postCategory = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],

            'slug' => [
                'nullable',
                'string',
                'max:180',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('post_categories', 'slug')->ignore($postCategory?->id),
            ],

            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'name.required' => 'عنوان دسته‌بندی را وارد کنید.',
            'slug.regex' => 'نامک باید انگلیسی و شامل حروف کوچک، عدد و خط تیره باشد.',
            'slug.unique' => 'این نامک قبلاً استفاده شده است.',
        ]);
    }

    private function makeUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $slug = Str::slug($value);

        if ($slug === '') {
            $slug = 'category';
        }

        $original = $slug;
        $counter = 2;

        while (
            PostCategory::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $original . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
