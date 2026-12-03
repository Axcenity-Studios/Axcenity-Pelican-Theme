{{-- SPDX-License-Identifier: AGPL-3.0-only --}}
{{--
    The Axcenity server card while its live numbers load (overrides
    resources/views/livewire/server-entry-placeholder.blade.php for panel 1.0.0-rc.4).
--}}
@php
    $icon = $server->icon ?? $server->egg->icon;
@endphp
<div class="ax-card"
     data-tone="idle"
     data-loading
     role="link"
     tabindex="0"
     x-on:click="{{ $component->redirectUrl() }}"
     x-on:keydown.enter="{{ $component->redirectUrl() }}"
     x-on:auxclick.prevent="if ($event.button === 1) {{ $component->redirectUrl(true) }}">

    <div class="ax-card-head">
        <div class="ax-card-icon">
            @if ($icon)
                <img src="{{ $icon }}" alt="" loading="lazy">
            @else
                <span class="ax-card-mark" aria-hidden="true"></span>
            @endif
        </div>
        <div class="ax-card-title">
            <h2 class="ax-card-name">{{ $server->name }}</h2>
            <p class="ax-card-sub"><span class="ax-micro">{{ $server->egg->name }}</span></p>
        </div>
    </div>

    <div class="ax-card-status">
        <span class="ax-pill">
            <x-filament::loading-indicator class="ax-spinner" />
            <span class="ax-micro">{{ trans('server/dashboard.loading') }}</span>
        </span>
        <span class="ax-card-address ax-mono">{{ $server->allocation?->display_address ?? trans('server/dashboard.none') }}</span>
    </div>

    <div class="ax-meters">
        @foreach (['CPU', 'Memory', 'Disk'] as $label)
            <div class="ax-meter">
                <div class="ax-meter-top">
                    <span class="ax-micro">{{ $label }}</span>
                    <span class="ax-mono ax-meter-value ax-weak">…</span>
                </div>
                <div class="ax-meter-track"><div class="ax-meter-fill" style="width: 0%"></div></div>
            </div>
        @endforeach
    </div>
</div>
