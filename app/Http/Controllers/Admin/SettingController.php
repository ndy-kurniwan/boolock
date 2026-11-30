<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => Setting::query()->orderBy('setting_key')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.settings.create', ['setting' => new Setting]);
    }

    public function store(Request $request): RedirectResponse
    {
        Setting::create($request->validate($this->rules()));

        return redirect()->route('admin.settings.index')->with('status', 'Pengaturan berhasil ditambahkan.');
    }

    public function show(Setting $setting): View
    {
        return view('admin.settings.show', compact('setting'));
    }

    public function edit(Setting $setting): View
    {
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request, Setting $setting): RedirectResponse
    {
        $setting->update($request->validate($this->rules($setting)));

        return redirect()->route('admin.settings.index')->with('status', 'Pengaturan berhasil diperbarui.');
    }

    public function destroy(Setting $setting): RedirectResponse
    {
        $setting->delete();

        return redirect()->route('admin.settings.index')->with('status', 'Pengaturan berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?Setting $setting = null): array
    {
        $keyRule = Rule::unique('settings', 'setting_key');

        if ($setting !== null) {
            $keyRule->ignore($setting);
        }

        return [
            'setting_key' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9._-]+$/', $keyRule],
            'setting_value' => ['nullable', 'string'],
        ];
    }
}
