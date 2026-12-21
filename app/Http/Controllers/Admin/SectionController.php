<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Section;
use App\Support\Builder\SectionDefaults;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Page builder (from Charminja): add, edit, reorder, hide and delete the
 * sections of an area (home:en, page:12, after:fa, ...).
 */
class SectionController extends Controller
{
    public function index(Request $request)
    {
        $area = $this->area($request->query('area', 'home:en'));
        $saved = Section::query()->where('area', $area)->orderBy('sort')->get();

        return view('admin.sections.index', [
            'area' => $area,
            'areaLabel' => $this->areaLabel($area),
            'sections' => $saved,
            'hasDefaults' => SectionDefaults::rows($area) !== [],
            'schema' => Section::SCHEMA,
            'previewUrl' => $this->previewUrl($area),
        ]);
    }

    public function create(Request $request)
    {
        $type = $request->query('type');
        abort_unless(isset(Section::SCHEMA[$type]), 404);

        return $this->form(new Section(['type' => $type, 'area' => $this->area($request->query('area')), 'is_active' => true, 'data' => []]));
    }

    public function edit(Section $section)
    {
        return $this->form($section);
    }

    public function store(Request $request)
    {
        $type = $request->input('type');
        abort_unless(isset(Section::SCHEMA[$type]), 404);
        $area = $this->area($request->input('area'));

        Section::create([
            'area' => $area,
            'type' => $type,
            'title' => $request->input('admin_title'),
            'data' => $this->clean(Section::SCHEMA[$type]['fields'], (array) $request->input('data', [])),
            'sort' => (int) Section::query()->where('area', $area)->max('sort') + 1,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.sections.index', ['area' => $area])->with('status', 'سکشن اضافه شد.');
    }

    public function update(Request $request, Section $section)
    {
        $section->update([
            'title' => $request->input('admin_title'),
            'data' => $this->clean(Section::SCHEMA[$section->type]['fields'], (array) $request->input('data', [])),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.sections.index', ['area' => $section->area])->with('status', 'ذخیره شد.');
    }

    public function destroy(Section $section)
    {
        $section->delete();

        return back()->with('status', 'سکشن حذف شد.');
    }

    public function toggle(Section $section)
    {
        $section->update(['is_active' => ! $section->is_active]);

        return back();
    }

    public function move(Request $request, Section $section)
    {
        $list = Section::query()->where('area', $section->area)->orderBy('sort')->get()->values()->all();
        $i = array_search($section->id, array_map(fn ($s) => $s->id, $list), true);
        $j = $request->input('dir') === 'up' ? $i - 1 : $i + 1;

        if ($j >= 0 && $j < count($list)) {
            [$list[$i], $list[$j]] = [$list[$j], $list[$i]];
            DB::transaction(function () use ($list) {
                foreach ($list as $pos => $s) {
                    $s->update(['sort' => $pos]);
                }
            });
        }

        return back();
    }

    /** Saves the default layout of an area so every part of it becomes editable. */
    public function seed(Request $request)
    {
        $area = $this->area($request->input('area'));

        if (Section::query()->where('area', $area)->exists()) {
            return back()->withErrors(['seed' => 'این بخش از قبل سکشن دارد.']);
        }

        foreach (SectionDefaults::rows($area) as $i => [$type, $data]) {
            Section::create(['area' => $area, 'type' => $type, 'data' => $data, 'sort' => $i, 'is_active' => true]);
        }

        return back()->with('status', 'چیدمان پیش‌فرض ساخته شد. حالا هر سکشن را ویرایش کن.');
    }

    private function form(Section $section)
    {
        return view('admin.sections.form', [
            'section' => $section,
            'schema' => Section::SCHEMA[$section->type],
            'areaLabel' => $this->areaLabel($section->area),
        ]);
    }

    private function area(?string $area): string
    {
        $area = (string) $area;
        abort_unless(isset(Section::AREAS[$area]) || preg_match('/^page:\d+$/', $area), 404);

        return $area;
    }

    private function areaLabel(string $area): string
    {
        if (str_starts_with($area, 'page:')) {
            $page = Page::query()->find((int) substr($area, 5));

            return 'صفحه: '.($page?->title ?? '#'.substr($area, 5));
        }

        return Section::AREAS[$area];
    }

    private function previewUrl(string $area): string
    {
        return match (true) {
            str_starts_with($area, 'page:') => Page::query()->find((int) substr($area, 5))?->url() ?? site_url(),
            str_ends_with($area, ':en') => site_url('', 'en'),
            default => site_url('', 'fa'),
        };
    }

    /** Only fields defined in SCHEMA are stored, with the right type. */
    private function clean(array $fields, array $input): array
    {
        $out = [];
        foreach ($fields as $key => $f) {
            $v = $input[$key] ?? null;
            $out[$key] = match ($f['type']) {
                'bool' => (bool) $v,
                'number' => $v === null || $v === '' ? ($f['default'] ?? null) : (int) $v,
                'select' => array_key_exists((string) $v, $f['options']) ? (string) $v : (string) array_key_first($f['options']),
                'media', 'video', 'url' => $this->cleanUrl($v),
                'repeater' => array_values(array_filter(
                    array_map(fn ($row) => $this->clean($f['fields'], (array) $row), array_values((array) $v)),
                    fn ($row) => array_filter($row, fn ($x) => $x !== null && $x !== '' && $x !== false) !== []
                )),
                default => is_string($v) ? trim($v) : null,
            };
        }

        return $out;
    }

    /** absolute http(s) URL, or a site-relative path; anything else (javascript:, data:) is dropped */
    private function cleanUrl(mixed $v): string
    {
        $v = trim((string) $v);

        return preg_match('#^(https?://|/|\#)#i', $v) ? $v : '';
    }
}
