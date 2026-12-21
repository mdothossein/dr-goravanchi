<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function __construct(private readonly MediaService $media) {}

    public function index(Request $request)
    {
        $items = Media::query()->latest('id')->paginate(48);

        // the media picker in the section forms reads this as JSON
        if ($request->wantsJson()) {
            return response()->json([
                'data' => $items->map(fn (Media $m) => ['id' => $m->id, 'url' => $m->url(), 'thumb' => $m->url('thumb'), 'name' => $m->original_name, 'mime' => $m->mime]),
                'next' => $items->nextPageUrl(),
            ]);
        }

        return view('admin.media', ['items' => $items]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'files' => ['required', 'array', 'max:20'],
            'files.*' => ['file', 'max:51200'],
        ], ['files.*.max' => 'حداکثر حجم هر فایل ۵۰ مگابایت است.']);

        $created = [];
        foreach ($request->file('files') as $file) {
            $m = $this->media->store($file, $request->user()->id);
            $created[] = ['id' => $m->id, 'url' => $m->url(), 'thumb' => $m->url('thumb'), 'name' => $m->original_name, 'mime' => $m->mime];
        }

        if ($request->wantsJson()) {
            return response()->json(['data' => $created]);
        }

        return back()->with('status', count($created).' فایل آپلود شد.');
    }

    public function destroy(Media $medium)
    {
        $this->media->delete($medium);

        return back()->with('status', 'حذف شد.');
    }
}
