<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * نمایش کتابخانه رسانه
     */
    public function index(Request $request)
    {
        $query = Media::query()->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%")
                    ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            if ($request->type === 'image') {
                $query->where('mime_type', 'like', 'image/%');
            } elseif ($request->type === 'other') {
                $query->where('mime_type', 'not like', 'image/%');
            }
        }

        $media = $query->paginate(24)->withQueryString();

        $totalCount = Media::count();
        $imageCount = Media::where('mime_type', 'like', 'image/%')->count();
        $totalSize = Media::sum('size');

        return view('admin.media.index', compact(
            'media',
            'totalCount',
            'imageCount',
            'totalSize'
        ));
    }

    /**
     * نمایش تصاویر برای انتخاب در ادیتور مقاله
     */
    public function picker(Request $request)
    {
        $query = Media::query()
            ->where('mime_type', 'like', 'image/%')
            ->latest();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%")
                    ->orWhere('alt_text', 'like', "%{$search}%");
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
                    'path' => $item->path,
                ];
            })->values(),

            'current_page' => $media->currentPage(),
            'last_page' => $media->lastPage(),
        ]);
    }

    /**
     * آپلود تصاویر از صفحه کتابخانه رسانه
     */
    public function store(Request $request)
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:20'],
            'files.*' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp,gif',
                'max:5120',
            ],
        ], [
            'files.required' => 'لطفاً حداقل یک تصویر انتخاب کنید.',
            'files.max' => 'حداکثر ۲۰ تصویر را می‌توانید هم‌زمان آپلود کنید.',
            'files.*.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'files.*.mimes' => 'فرمت تصویر باید JPG، PNG، WEBP یا GIF باشد.',
            'files.*.max' => 'حجم هر تصویر نباید بیشتر از ۵ مگابایت باشد.',
        ]);

        $uploadedCount = 0;

        foreach ($request->file('files') as $file) {
            $path = null;

            try {
                $extension = strtolower($file->extension() ?: 'jpg');
                $fileName = Str::uuid()->toString() . '.' . $extension;

                $directory = 'media/' . now()->format('Y/m');

                $path = $file->storeAs(
                    $directory,
                    $fileName,
                    'public'
                );

                if (!$path) {
                    throw new \RuntimeException('ذخیره فایل انجام نشد.');
                }

                Media::create([
                    'name' => pathinfo(
                        $file->getClientOriginalName(),
                        PATHINFO_FILENAME
                    ),
                    'file_name' => $fileName,
                    'path' => $path,
                    'disk' => 'public',
                    'mime_type' => $file->getMimeType(),
                    'extension' => $extension,
                    'size' => $file->getSize(),
                    'uploaded_by' => auth()->id(),
                ]);

                $uploadedCount++;

            } catch (\Throwable $e) {
                if ($path && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }

                report($e);

                return back()->withErrors([
                    'upload' => 'در ذخیره یکی از تصاویر مشکلی پیش آمد. لطفاً دوباره تلاش کنید.',
                ]);
            }
        }

        return redirect()
            ->route('admin.media.index')
            ->with('success', $uploadedCount . ' تصویر با موفقیت آپلود شد.');
    }

    /**
     * آپلود مستقیم تصویر از داخل ادیتور مقاله
     */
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
            'file.required' => 'لطفاً یک تصویر انتخاب کنید.',
            'file.image' => 'فایل انتخاب‌شده تصویر معتبر نیست.',
            'file.mimes' => 'فرمت تصویر باید JPG، PNG، WEBP یا GIF باشد.',
            'file.max' => 'حجم تصویر نباید بیشتر از ۵ مگابایت باشد.',
        ]);

        $file = $request->file('file');

        $extension = strtolower($file->extension() ?: 'jpg');
        $fileName = Str::uuid()->toString() . '.' . $extension;
        $directory = 'media/' . now()->format('Y/m');

        $path = $file->storeAs(
            $directory,
            $fileName,
            'public'
        );

        if (!$path) {
            return response()->json([
                'message' => 'ذخیره تصویر با خطا مواجه شد.',
            ], 500);
        }

        try {
            $media = Media::create([
                'name' => pathinfo(
                    $file->getClientOriginalName(),
                    PATHINFO_FILENAME
                ),
                'file_name' => $fileName,
                'path' => $path,
                'disk' => 'public',
                'mime_type' => $file->getMimeType(),
                'extension' => $extension,
                'size' => $file->getSize(),
                'uploaded_by' => auth()->id(),
            ]);

            return response()->json([
                'message' => 'تصویر با موفقیت آپلود شد.',
                'data' => [
                    'id' => $media->id,
                    'name' => $media->name,
                    'url' => $media->url,
                    'alt' => $media->alt_text,
                    'path' => $media->path,
                ],
            ]);

        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);

            report($e);

            return response()->json([
                'message' => 'ذخیره اطلاعات تصویر در پایگاه داده ناموفق بود.',
            ], 500);
        }
    }

    /**
     * ویرایش اطلاعات رسانه
     */
    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:1000'],
        ]);

        $media->update($validated);

        return back()->with(
            'success',
            'اطلاعات تصویر با موفقیت ویرایش شد.'
        );
    }

    /**
     * حذف رسانه
     */
    public function destroy(Media $media)
    {
        $path = $media->path;
        $disk = $media->disk ?: 'public';

        $media->delete();

        if ($path && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }

        return back()->with(
            'success',
            'تصویر با موفقیت حذف شد.'
        );
    }
}
