<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ContentVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

/**
 * Maintenance buttons. The host has no SSH, so the commands that would
 * normally run in a terminal run from here.
 */
class SystemController extends Controller
{
    private const COMMANDS = [
        'migrate' => ['migrate', ['--force' => true], 'به‌روزرسانی دیتابیس'],
        'clear' => ['optimize:clear', [], 'پاک کردن کش تنظیمات، روت‌ها و قالب‌ها'],
        'optimize' => ['optimize', [], 'ساخت دوبارهٔ کش تنظیمات و روت‌ها (برای سرعت)'],
    ];

    public function index()
    {
        return view('admin.system', ['commands' => self::COMMANDS, 'output' => session('output')]);
    }

    public function run(Request $request)
    {
        $key = (string) $request->input('command');

        if ($key === 'pages') {
            ContentVersion::bump();

            return back()->with('status', 'کش صفحه‌ها خالی شد؛ همهٔ صفحه‌ها در بازدید بعدی از نو ساخته می‌شوند.');
        }

        abort_unless(isset(self::COMMANDS[$key]), 404);
        [$command, $args] = self::COMMANDS[$key];
        Artisan::call($command, $args);

        return back()->with('status', 'انجام شد: '.self::COMMANDS[$key][2])->with('output', trim(Artisan::output()));
    }
}
