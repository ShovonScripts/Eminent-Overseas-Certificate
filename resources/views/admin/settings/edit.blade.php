@extends('layouts.admin')

@section('title', 'System Settings')
@section('eyebrow', 'System Configuration')

@section('topbar_actions')
    <a class="btn btn-ghost" href="{{ route('admin.dashboard') }}">&larr; Back to dashboard</a>
@endsection

@section('content')
    <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('put')

        <div class="card">
            <div class="card-head">
                <div>
                    <h2>School Information</h2>
                    <p>These institutional details appear on certificates, verification pages, and correspondence.</p>
                </div>
            </div>

            <div class="card-body">
                <div class="form-grid">
                    <div class="field span-2">
                        <label for="school_name">Official School Name</label>
                        <input id="school_name" class="input" name="school_name" type="text" required
                               value="{{ old('school_name', $settings['school_name'] ?? config('school.name')) }}">
                        @error('school_name')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field span-2">
                        <label for="school_address">Campus Address</label>
                        <textarea id="school_address" class="textarea" name="school_address" required rows="3">{{ old('school_address', $settings['school_address'] ?? config('school.address')) }}</textarea>
                        @error('school_address')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="school_phone">Contact Phone</label>
                        <input id="school_phone" class="input" name="school_phone" type="text" required
                               value="{{ old('school_phone', $settings['school_phone'] ?? config('school.phone')) }}">
                        @error('school_phone')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="school_email">Official Email</label>
                        <input id="school_email" class="input" name="school_email" type="email" required
                               value="{{ old('school_email', $settings['school_email'] ?? config('school.email')) }}">
                        @error('school_email')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="school_website">Website</label>
                        <input id="school_website" class="input" name="school_website" type="url"
                               value="{{ old('school_website', $settings['school_website'] ?? config('school.website')) }}">
                        @error('school_website')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="verify_base_url">Verification Base URL</label>
                        <input id="verify_base_url" class="input" name="verify_base_url" type="url"
                               placeholder="{{ config('school.verify_base_url') }}"
                               value="{{ old('verify_base_url', $settings['verify_base_url'] ?? '') }}">
                        <div class="help">Optional override for QR verification links.</div>
                        @error('verify_base_url')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field span-2">
                        <label for="number_prefix">Certificate Number Prefix</label>
                        <input id="number_prefix" class="input" name="number_prefix" type="text" maxlength="10"
                               placeholder="{{ config('school.number_prefix') }}"
                               value="{{ old('number_prefix', $settings['number_prefix'] ?? '') }}">
                        <div class="help">Max 10 characters, letters/numbers/hyphens only (e.g. EOC).</div>
                        @error('number_prefix')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <h2>Certificate Graphical Assets</h2>
                    <p>High-resolution images embedded directly in DomPDF certificate generation.</p>
                </div>
            </div>

            <div class="card-body">
                <div class="form-grid">
                    @php
                        $assetFields = [
                            [
                                'key' => 'logo_path',
                                'reset' => 'reset_logo',
                                'label' => 'School Logo',
                                'default' => config('school.images.logo'),
                                'help' => 'PNG, JPG, or GIF, max 2MB. Recommended: 300x300px transparent PNG.',
                                'resetLabel' => 'Reset to default logo',
                            ],
                            [
                                'key' => 'background_path',
                                'reset' => 'reset_background',
                                'label' => 'A4 Certificate Border Background',
                                'default' => config('school.images.background'),
                                'help' => 'PNG, JPG, or GIF, max 2MB. Recommended: A4 2480x3508px portrait.',
                                'resetLabel' => 'Reset to default border background',
                            ],
                            [
                                'key' => 'divider_path',
                                'reset' => 'reset_divider',
                                'label' => 'Gold Header Divider',
                                'default' => config('school.images.divider'),
                                'help' => 'PNG, JPG, or GIF, max 2MB. Recommended: wide tapered gold line (e.g. 1400x20px).',
                                'resetLabel' => 'Reset to default divider',
                            ],
                            [
                                'key' => 'seal_path',
                                'reset' => 'reset_seal',
                                'label' => 'Official School Seal / Stamp',
                                'default' => config('school.images.seal'),
                                'help' => 'PNG, JPG, or GIF, max 2MB. Recommended: 300x300px transparent PNG.',
                                'resetLabel' => 'Reset to default seal',
                            ],
                        ];
                    @endphp

                    @foreach ($assetFields as $asset)
                        @php
                            $customPath = $settings[$asset['key']] ?? null;
                            $previewPath = $customPath ?: $asset['default'];
                        @endphp
                        <div class="field">
                            <label for="{{ $asset['key'] }}">{{ $asset['label'] }}</label>
                            @if ($previewPath)
                                <div class="current-asset">
                                    <img src="{{ asset($previewPath) }}" alt="{{ $asset['label'] }} preview" style="max-height: 56px; max-width: 140px; object-fit: contain;">
                                    <span>{{ $customPath ? 'Custom asset active' : 'Default asset active' }}</span>
                                </div>
                            @endif
                            @if ($customPath)
                                <label class="check" style="margin-bottom: 6px;">
                                    <input type="checkbox" name="{{ $asset['reset'] }}" value="1">
                                    <span>{{ $asset['resetLabel'] }}</span>
                                </label>
                            @endif
                            <input id="{{ $asset['key'] }}" class="input" name="{{ $asset['key'] }}" type="file" accept="image/png,image/jpeg,image/gif">
                            <div class="help">{{ $asset['help'] }}</div>
                            @error($asset['key'])<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    <span>Save Settings</span>
                </button>
            </div>
        </div>
    </form>
@endsection
