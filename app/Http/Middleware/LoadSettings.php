<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Settings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class LoadSettings
{
    public function handle(Request $request, Closure $next)
    {
        $settings = Settings::values();
        $school = Config::get('school', []);
        $images = $school['images'] ?? [];

        Config::set('school', array_replace($school, [
            'name' => ! empty($settings['school_name']) ? $settings['school_name'] : $school['name'],
            'address' => ! empty($settings['school_address']) ? $settings['school_address'] : $school['address'],
            'phone' => ! empty($settings['school_phone']) ? $settings['school_phone'] : $school['phone'],
            'email' => ! empty($settings['school_email']) ? $settings['school_email'] : $school['email'],
            'website' => ! empty($settings['school_website']) ? $settings['school_website'] : ($school['website'] ?? null),
            'verify_base_url' => ! empty($settings['verify_base_url']) ? $settings['verify_base_url'] : $school['verify_base_url'],
            'number_prefix' => ! empty($settings['number_prefix']) ? $settings['number_prefix'] : $school['number_prefix'],
            'images' => array_replace($images, [
                'logo' => ! empty($settings['logo_path']) ? $settings['logo_path'] : ($images['logo'] ?? null),
                'background' => ! empty($settings['background_path']) ? $settings['background_path'] : ($images['background'] ?? null),
                'seal' => ! empty($settings['seal_path']) ? $settings['seal_path'] : ($images['seal'] ?? null),
                'divider' => ! empty($settings['divider_path']) ? $settings['divider_path'] : ($images['divider'] ?? null),
            ]),
        ]));

        return $next($request);
    }
}
