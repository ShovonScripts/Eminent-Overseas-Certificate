<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settings;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $settings = Settings::values();

        return view('admin.settings.edit', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request, AdminActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403);

        $oldSettings = Settings::values();

        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'school_address' => ['required', 'string', 'max:500'],
            'school_phone' => ['required', 'string', 'max:50'],
            'school_email' => ['required', 'email', 'max:255'],
            'school_website' => ['nullable', 'url', 'max:255'],
            'verify_base_url' => ['nullable', 'url', 'max:255'],
            'number_prefix' => ['nullable', 'string', 'max:10', 'regex:/^[A-Za-z0-9_-]+$/'],
            'logo_path' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,gif', 'max:2048'],
            'background_path' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,gif', 'max:2048'],
            'seal_path' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,gif', 'max:2048'],
            'divider_path' => ['nullable', 'file', 'image', 'mimes:png,jpg,jpeg,gif', 'max:2048'],
            'reset_logo' => ['nullable', 'boolean'],
            'reset_background' => ['nullable', 'boolean'],
            'reset_seal' => ['nullable', 'boolean'],
            'reset_divider' => ['nullable', 'boolean'],
        ]);

        $resetMap = [
            'reset_logo' => 'logo_path',
            'reset_background' => 'background_path',
            'reset_seal' => 'seal_path',
            'reset_divider' => 'divider_path',
        ];

        foreach ($resetMap as $flag => $settingKey) {
            if ($request->boolean($flag)) {
                $this->deleteStoredAsset($oldSettings[$settingKey] ?? null);
                Settings::where('key', $settingKey)->delete();
            }
        }

        Settings::flushCache();

        $nullableTextKeys = ['school_website', 'verify_base_url', 'number_prefix'];

        foreach ($validated as $key => $value) {
            if (array_key_exists($key, $resetMap)) {
                continue;
            }

            if ($value === null || $value === '') {
                if (in_array($key, $nullableTextKeys, true)) {
                    Settings::where('key', $key)->delete();
                }
                continue;
            }

            if ($value instanceof UploadedFile) {
                $this->deleteStoredAsset($oldSettings[$key] ?? null);
                $path = $value->store('images/certificate', 'public');
                Settings::set($key, '/storage/'.$path);
            } else {
                Settings::set($key, (string) $value);
            }
        }

        Settings::flushCache();

        $newSettings = Settings::values();

        $logger->logSettingsChanged($oldSettings, $newSettings, $request);

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Settings updated successfully.');
    }

    private function deleteStoredAsset(?string $settingValue): void
    {
        if (! $settingValue || ! str_starts_with($settingValue, '/storage/')) {
            return;
        }

        $relativePath = substr($settingValue, strlen('/storage/'));
        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
