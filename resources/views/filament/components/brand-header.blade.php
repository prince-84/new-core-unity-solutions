@php
    $isAuthPage = request()->routeIs('filament.*.auth.*');
@endphp

<div class="fi-brand-header flex items-center gap-2.5 sm:gap-3.5 select-none overflow-hidden" style="display: flex; align-items: center; gap: 0.875rem; text-decoration: none;">
    <div class="flex items-center shrink-0">
        <img 
            src="{{ asset('logo2.png') }}" 
            alt="Core Unity Solutions" 
            style="{{ $isAuthPage ? 'height: 2.75rem; width: auto; max-width: 190px;' : 'height: 2.35rem; width: auto; max-width: 155px;' }} object-fit: contain; flex-shrink: 0;"
            class="h-7 sm:h-8 md:h-[2.35rem] w-auto object-contain shrink-0"
            loading="eager"
        />
    </div>

    @unless($isAuthPage)
    <div class="hidden sm:block h-7 w-[1px] bg-slate-200 shrink-0" style="height: 1.75rem; width: 1px; background-color: #e2e8f0;"></div>

    <div class="fi-brand-header-text flex flex-col justify-center min-w-0" style="display: flex; flex-direction: column; justify-content: center; min-width: 0;">
        <span class="fi-brand-title text-xs sm:text-sm md:text-base font-bold text-slate-900 tracking-tight leading-tight truncate" style="color: #0f172a; font-weight: 700; line-height: 1.25; letter-spacing: -0.015em;">
            Content Management System
        </span>
        <span class="fi-brand-subtitle text-[10px] sm:text-xs font-semibold text-[#cc2936] tracking-wider uppercase truncate" style="color: #cc2936; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; margin-top: 1px;">
            Core Unity Solutions
        </span>
    </div>
    @endunless
</div>
