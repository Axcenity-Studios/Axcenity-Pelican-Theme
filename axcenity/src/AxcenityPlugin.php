<?php

// SPDX-License-Identifier: AGPL-3.0-only
// Copyright (C) 2026 Axcenity. Source: https://github.com/Axcenity-Studios/Axcenity-Pelican-Theme

namespace Axcenity\Axcenity;

use App\Contracts\Plugins\HasTheme;
use App\Enums\CustomRenderHooks;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\View;

/**
 * The Axcenity Hub's look for the panel (Axcenity-Hub styles/source.css,
 * styles/ambient.css and docs/frontend/theme.md):
 *
 * - while the theme is picked: the Hub's neutral greys, blue accent and status
 *   colours, its self-hosted fonts (Inter, Plus Jakarta Sans, JetBrains Mono,
 *   served from /storage/axcenity/fonts), the dot grid, the lava-lamp glow,
 *   glass panels and tighter corners (resources/css/theme.css,
 *   resources/js/ambient.js), and the console in JetBrains Mono with more line
 *   height (resources/js/console.js);
 * - always: a footer link to this theme's source, and the server card
 *   (resources/views/livewire/server-entry*.blade.php, styled by
 *   resources/css/cards.css), which replaces Pelican's own.
 *
 * The card templates copy the panel's data and behaviour for 1.0.0-rc.4; the
 * plugin.json pins that version, so a panel update turns the plugin off
 * rather than showing a card that no longer fits.
 */
class AxcenityPlugin implements HasTheme
{
    /** Where this theme's source is offered to the panel's users (AGPL-3.0 section 13). */
    public const SOURCE_URL = 'https://github.com/Axcenity-Studios/Axcenity-Pelican-Theme';

    private static bool $viewsAdded = false;

    public function getId(): string
    {
        return 'axcenity';
    }

    public function register(Panel $panel): void
    {
        // Our templates are found before the panel's own for the same names.
        if (!self::$viewsAdded) {
            View::getFinder()->prependLocation(__DIR__ . '/../resources/views');
            self::$viewsAdded = true;
        }

        $panel->renderHook(PanelsRenderHook::HEAD_END, fn (): string => '<style>' . self::asset('css/cards.css') . '</style>');

        // The panel's users are offered this theme's source on every page, whether or
        // not the theme is picked, since the card templates apply either way.
        $panel->renderHook(CustomRenderHooks::FooterEnd->value, fn (): string => '<a class="ax-source-link" href="' . e(self::SOURCE_URL) . '" target="_blank" rel="noopener">Theme source (AGPL-3.0)</a>');
    }

    public function boot(Panel $panel): void {}

    public function getThemeColors(): array
    {
        return [
            // The Hub's accent: #19A0FF on dark, #0B67B8 on light.
            'primary' => Color::hex('#19A0FF'),
            'info' => Color::hex('#19A0FF'),
            'success' => Color::hex('#4CC38A'),
            'warning' => Color::hex('#E5B454'),
            'danger' => Color::hex('#F07178'),
            // The editor's neutral greys (app #171717, panel #1E1E1E, text #E8E8EA).
            'gray' => [
                50 => '#FAFAFA',
                100 => '#F4F4F5',
                200 => '#E8E8EA',
                300 => '#D4D4D8',
                400 => '#A1A1AA',
                500 => '#8E8E96',
                600 => '#63636B',
                700 => '#424242',
                800 => '#292929',
                900 => '#1E1E1E',
                950 => '#171717',
            ],
        ];
    }

    /** The fonts are self-hosted in theme.css, so no font provider. */
    public function getThemeFont(): ?string
    {
        return null;
    }

    public function getThemeViteEntry(): string|array|null
    {
        return null;
    }

    public function getThemeRenderHooks(): array
    {
        return [
            PanelsRenderHook::HEAD_END => fn (): string => '<link rel="preload" href="/storage/axcenity/fonts/Inter-Regular.ttf" as="font" type="font/ttf" crossorigin>'
                . '<link rel="preload" href="/storage/axcenity/fonts/PlusJakartaSans-Variable.ttf" as="font" type="font/ttf" crossorigin>'
                . '<link rel="preload" href="/storage/axcenity/fonts/JetBrainsMono-Regular.ttf" as="font" type="font/ttf" crossorigin>'
                . '<style>' . self::asset('css/theme.css') . '</style>'
                . '<script>' . self::asset('js/ambient.js') . '</script>'
                . '<script>' . self::asset('js/console.js') . '</script>',
        ];
    }

    private static function asset(string $path): string
    {
        static $cache = [];

        return $cache[$path] ??= (string) file_get_contents(__DIR__ . '/../resources/' . $path);
    }
}
