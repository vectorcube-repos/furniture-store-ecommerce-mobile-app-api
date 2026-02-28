@php
    $brandName = filament()->getBrandName();
    $brandLogo = filament()->getBrandLogo();
    $brandLogoHeight = filament()->getBrandLogoHeight() ?? '1.5rem';
    $darkModeBrandLogo = filament()->getDarkModeBrandLogo();
    $hasDarkModeBrandLogo = filled($darkModeBrandLogo);

    $getLogoClasses = fn (bool $isDarkMode): string => \Illuminate\Support\Arr::toCssClasses([
        'fi-logo',
        'fi-logo-light' => $hasDarkModeBrandLogo && (! $isDarkMode),
        'fi-logo-dark' => $isDarkMode,
    ]);

    $logoStyles = "height: {$brandLogoHeight}";
@endphp

@capture($content, $logo, $isDarkMode = false)
    <div class="fi-logo-ctn" style="display: inline-flex; flex-direction: row; flex-wrap: nowrap; align-items: center; gap: 0.75rem;">
        @if ($logo instanceof \Illuminate\Contracts\Support\Htmlable)
            <div
                {{
                    $attributes
                        ->class([$getLogoClasses($isDarkMode)])
                        ->style([$logoStyles, 'flex-shrink: 0'])
                }}
            >
                {{ $logo }}
            </div>
        @elseif (filled($logo))
            <img
                alt="{{ __('filament-panels::layout.logo.alt', ['name' => $brandName]) }}"
                src="{{ $logo }}"
                {{
                    $attributes
                        ->class([$getLogoClasses($isDarkMode)])
                        ->style([$logoStyles, 'flex-shrink: 0'])
                }}
            />
        @endif
        @if (filled($brandName))
            <span style="flex-shrink: 0; margin-top: 0.3rem; white-space: nowrap; font-size: 1.25rem; font-weight: 600; letter-spacing: -0.025em; color: rgb(3 7 18);" class="dark:text-white">{{ $brandName }}</span>
        @endif
    </div>
@endcapture

{{ $content($brandLogo) }}

@if ($hasDarkModeBrandLogo)
    {{ $content($darkModeBrandLogo, isDarkMode: true) }}
@endif
