{{-- SPDX-License-Identifier: AGPL-3.0-only --}}
{{--
    The Axcenity server card (overrides resources/views/livewire/server-entry.blade.php
    for panel 1.0.0-rc.4). The same data and behaviour as Pelican's card: polls every
    15 s, opens the console on click, middle-click opens it in a new tab, and the
    power menu doesn't open the console. Styles: .ax-card in resources/css/cards.css.
--}}
@use('App\Enums\ServerResourceType', 'R')
@php
    $actiongroup = \App\Filament\App\Resources\Servers\Pages\ListServers::getPowerActionGroup()->record($server);
    $icon = $server->icon ?? $server->egg->icon;

    $serverEntryColumn = $column ?? \App\Filament\Components\Tables\Columns\ServerEntryColumn::make('server_entry');
    $nodeStatistics = $server->node->statistics();
    $nodeSystemInfo = $server->node->systemInformation();

    $warningPercent = ($serverEntryColumn->getWarningThresholdPercent() ?? 0.7) * 100;
    $dangerPercent = ($serverEntryColumn->getDangerThresholdPercent() ?? 0.9) * 100;

    $cpuMax = R::CPULimit->getResourceAmount($server) === 0 ? (($nodeSystemInfo['cpu_count'] ?? 0) * 100) : R::CPULimit->getResourceAmount($server);
    $memMax = R::MemoryLimit->getResourceAmount($server) === 0 ? ($nodeStatistics['memory_total'] ?? 0) : R::MemoryLimit->getResourceAmount($server);
    $diskMax = R::DiskLimit->getResourceAmount($server) === 0 ? ($nodeStatistics['disk_total'] ?? 0) : R::DiskLimit->getResourceAmount($server);

    $meters = [
        ['label' => 'CPU', 'current' => R::CPU->getResourceAmount($server), 'max' => $cpuMax,
         'text' => $server->formatResource(R::CPU, 0), 'limit' => $server->formatResource(R::CPULimit, 0)],
        ['label' => 'Memory', 'current' => R::Memory->getResourceAmount($server), 'max' => $memMax,
         'text' => $server->formatResource(R::Memory), 'limit' => $server->formatResource(R::MemoryLimit)],
        ['label' => 'Disk', 'current' => R::Disk->getResourceAmount($server), 'max' => $diskMax,
         'text' => $server->formatResource(R::Disk), 'limit' => $server->formatResource(R::DiskLimit)],
    ];

    $condition = $server->condition;
    $tone = match ($condition->getColor()) {
        'success' => 'ok',
        'warning' => 'warn',
        'danger' => 'bad',
        'info', 'primary' => 'info',
        default => 'idle',
    };
    $isRunning = $tone === 'ok';
@endphp
<div wire:poll.15s
     class="ax-card"
     data-tone="{{ $tone }}"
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
            <p class="ax-card-sub">
                <span class="ax-micro">{{ $server->egg->name }}</span>
                @if ($server->description)
                    <span class="ax-card-desc">{{ Str::limit($server->description, 60, preserveWords: true) }}</span>
                @endif
            </p>
        </div>

        @if ($actiongroup->isVisible())
            <div class="ax-card-actions" x-on:click.stop x-on:keydown.enter.stop>
                {{ $actiongroup }}
            </div>
        @endif
    </div>

    <div class="ax-card-status">
        <span class="ax-pill">
            <span class="ax-dot"></span>
            <span class="ax-micro">{{ $condition->getLabel() }}</span>
        </span>
        @if ($isRunning)
            <span class="ax-micro ax-weak">Up {{ $server->formatResource(R::Uptime) }}</span>
        @endif
        <span class="ax-card-address ax-mono" title="{{ trans('server/dashboard.network') }}">
            {{ $server->allocation?->display_address ?? trans('server/dashboard.none') }}
        </span>
    </div>

    <div class="ax-meters">
        @foreach ($meters as $meter)
            @php
                $percent = $meter['max'] > 0 ? min(100, ($meter['current'] / $meter['max']) * 100) : 0;
                $level = $percent >= $dangerPercent ? 'bad' : ($percent >= $warningPercent ? 'warn' : 'ok');
            @endphp
            <div class="ax-meter" data-level="{{ $level }}">
                <div class="ax-meter-top">
                    <span class="ax-micro">{{ $meter['label'] }}</span>
                    <span class="ax-mono ax-meter-value">{{ $meter['text'] }}<span class="ax-weak"> / {{ $meter['limit'] }}</span></span>
                </div>
                <div class="ax-meter-track" role="progressbar" aria-label="{{ $meter['label'] }}"
                     aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($percent) }}">
                    <div class="ax-meter-fill" style="width: {{ round($percent, 1) }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
</div>
