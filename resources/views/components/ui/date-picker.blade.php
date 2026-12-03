@props([
    'label' => null,
    'name' => 'date',
    'endName' => null,
    'mode' => 'day',
    'value' => null,
    'endValue' => null,
    'placeholder' => null,
    'error' => null,
    'disabled' => false,
    'required' => false,
])

@php
    $pickerId = $attributes->get('id', $name);
    $resolvedEndName = $endName ?? "{$name}_end";
    $resolvedStart = (string) old($name, $value ?? '');
    $resolvedEnd = (string) old($resolvedEndName, $endValue ?? '');
    $resolvedError = $error ?? (isset($errors) && $errors->has($name) ? $errors->first($name) : null);

    $defaultPlaceholder = match ($mode) {
        'month' => 'Pilih bulan...',
        'year' => 'Pilih tahun...',
        'range' => 'Pilih rentang tanggal...',
        default => 'Pilih tanggal...',
    };
    $resolvedPlaceholder = $placeholder ?? $defaultPlaceholder;

    $triggerStateClasses = $disabled
        ? 'bg-[#E4E8E3] text-[#737D75] border-[#E4E8E3] cursor-not-allowed'
        : ($resolvedError
            ? 'bg-[#FFFFFF] text-[#202923] border-[#C43D3D] focus:border-[#C43D3D] focus:ring-2 focus:ring-[#C43D3D]/20'
            : 'bg-[#FFFFFF] text-[#202923] border-[#E4E8E3] hover:border-[#737D75] focus:border-[#205438] focus:ring-2 focus:ring-[#205438]/20');
@endphp

<div
    x-data="{
        open: false,
        mode: @js($mode),
        disabled: @js((bool) $disabled),
        startValue: @js($resolvedStart),
        endValue: @js($resolvedEnd),
        placeholder: @js($resolvedPlaceholder),
        viewYear: {{ $resolvedStart && preg_match('/^\d{4}/', $resolvedStart, $m) ? (int) $m[0] : 'new Date().getFullYear()' }},
        viewMonth: {{ $resolvedStart && preg_match('/^\d{4}-(\d{2})/', $resolvedStart, $m) ? ((int) $m[1] - 1) : 'new Date().getMonth()' }},
        months: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        daysShort: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
        pad(n) { return String(n).padStart(2, '0'); },
        isoDate(y, m, d) { return `${y}-${this.pad(m + 1)}-${this.pad(d)}`; },
        get displayText() {
            if (this.mode === 'range') {
                if (this.startValue && this.endValue) return `${this.startValue} — ${this.endValue}`;
                if (this.startValue) return `${this.startValue} — ...`;
                return this.placeholder;
            }
            return this.startValue || this.placeholder;
        },
        get secondMonth() {
            return this.viewMonth === 11 ? 0 : this.viewMonth + 1;
        },
        get secondYear() {
            return this.viewMonth === 11 ? this.viewYear + 1 : this.viewYear;
        },
        get yearRangeStart() {
            return Math.floor(this.viewYear / 12) * 12;
        },
        daysInMonth(y, m) {
            return new Date(y, m + 1, 0).getDate();
        },
        firstWeekday(y, m) {
            return new Date(y, m, 1).getDay();
        },
        calendarCells(y, m) {
            const cells = [];
            const offset = this.firstWeekday(y, m);
            const total = this.daysInMonth(y, m);
            for (let i = 0; i < offset; i++) cells.push(null);
            for (let d = 1; d <= total; d++) cells.push({ day: d, iso: this.isoDate(y, m, d) });
            return cells;
        },
        prevMonth() {
            if (this.viewMonth === 0) { this.viewMonth = 11; this.viewYear--; }
            else { this.viewMonth--; }
        },
        nextMonth() {
            if (this.viewMonth === 11) { this.viewMonth = 0; this.viewYear++; }
            else { this.viewMonth++; }
        },
        selectDay(iso) {
            if (this.mode === 'range') {
                if (!this.startValue || (this.startValue && this.endValue)) {
                    this.startValue = iso;
                    this.endValue = '';
                } else if (iso < this.startValue) {
                    this.endValue = this.startValue;
                    this.startValue = iso;
                    this.open = false;
                } else {
                    this.endValue = iso;
                    this.open = false;
                }
                return;
            }
            this.startValue = iso;
            this.open = false;
        },
        selectMonth(idx) {
            this.startValue = `${this.viewYear}-${this.pad(idx + 1)}`;
            this.open = false;
        },
        selectYear(y) {
            this.startValue = String(y);
            this.viewYear = y;
            this.open = false;
        },
        isSelectedDay(iso) {
            return iso === this.startValue || (this.mode === 'range' && iso === this.endValue);
        },
        isInRange(iso) {
            return this.mode === 'range' && this.startValue && this.endValue && iso > this.startValue && iso < this.endValue;
        }
    }"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
    class="relative"
>
    @if ($label)
        <label for="{{ $pickerId }}" class="block font-sans text-[12px] font-medium text-[#46514A] mb-1">
            {{ $label }}
            @if ($required)
                <span class="text-[#C43D3D]">*</span>
            @endif
        </label>
    @endif

    <input type="hidden" name="{{ $name }}" :value="startValue" @disabled($disabled)>
    @if ($mode === 'range')
        <input type="hidden" name="{{ $resolvedEndName }}" :value="endValue" @disabled($disabled)>
    @endif

    <button
        id="{{ $pickerId }}"
        type="button"
        @click="if (!disabled) open = !open"
        @disabled($disabled)
        aria-haspopup="dialog"
        :aria-expanded="open"
        {{ $attributes->except(['id'])->merge(['class' => "w-full flex items-center justify-between gap-2 px-3 py-2 rounded-[6px] border font-sans text-sm text-left tabular-nums focus:outline-none transition {$triggerStateClasses}"]) }}
    >
        <span :class="!startValue ? 'text-[#737D75]' : 'text-[#202923]'" x-text="displayText"></span>
        <x-ui.icon name="calendar" class="w-4 h-4 shrink-0 text-[#737D75]" />
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition
        role="dialog"
        class="absolute z-40 mt-1 bg-[#FFFFFF] border border-[#E4E8E3] rounded-xl shadow-lg p-4 font-sans"
        :class="mode === 'range' ? 'w-full min-w-[300px] md:min-w-[540px]' : 'w-72'"
    >
        {{-- Mode: Day / Range --}}
        <template x-if="mode === 'day' || mode === 'range'">
            <div :class="mode === 'range' ? 'grid grid-cols-1 md:grid-cols-2 gap-4' : ''">
                {{-- Kalender Bulan 1 --}}
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <button type="button" @click="prevMonth()" class="w-7 h-7 inline-flex items-center justify-center rounded-[6px] text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] transition" aria-label="Bulan sebelumnya">
                            <x-ui.icon name="angle-left" class="w-3.5 h-3.5" />
                        </button>
                        <span class="text-sm font-semibold text-[#202923]" x-text="`${months[viewMonth]} ${viewYear}`"></span>
                        <button type="button" @click="nextMonth()" x-show="mode !== 'range'" class="w-7 h-7 inline-flex items-center justify-center rounded-[6px] text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] transition" aria-label="Bulan berikutnya">
                            <x-ui.icon name="angle-right" class="w-3.5 h-3.5" />
                        </button>
                        <span x-show="mode === 'range'" class="w-7"></span>
                    </div>

                    <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-medium text-[#737D75] mb-1">
                        <template x-for="d in daysShort" :key="d">
                            <div class="py-1" x-text="d"></div>
                        </template>
                    </div>

                    <div class="grid grid-cols-7 gap-1 text-center text-xs tabular-nums">
                        <template x-for="(cell, idx) in calendarCells(viewYear, viewMonth)" :key="idx">
                            <div>
                                <template x-if="cell">
                                    <button
                                        type="button"
                                        @click="selectDay(cell.iso)"
                                        :class="isSelectedDay(cell.iso)
                                            ? 'bg-[#205438] text-[#FFFFFF] font-semibold rounded-[6px]'
                                            : (isInRange(cell.iso)
                                                ? 'bg-[#EAF2EC] text-[#202923] rounded-[6px]'
                                                : 'text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] rounded-[6px]')"
                                        class="w-8 h-8 mx-auto flex items-center justify-center transition"
                                        x-text="cell.day"
                                    ></button>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Kalender Bulan 2 (Khusus Mode Range) --}}
                <template x-if="mode === 'range'">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="w-7"></span>
                            <span class="text-sm font-semibold text-[#202923]" x-text="`${months[secondMonth]} ${secondYear}`"></span>
                            <button type="button" @click="nextMonth()" class="w-7 h-7 inline-flex items-center justify-center rounded-[6px] text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] transition" aria-label="Bulan berikutnya">
                                <x-ui.icon name="angle-right" class="w-3.5 h-3.5" />
                            </button>
                        </div>

                        <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-medium text-[#737D75] mb-1">
                            <template x-for="d in daysShort" :key="d">
                                <div class="py-1" x-text="d"></div>
                            </template>
                        </div>

                        <div class="grid grid-cols-7 gap-1 text-center text-xs tabular-nums">
                            <template x-for="(cell, idx) in calendarCells(secondYear, secondMonth)" :key="idx">
                                <div>
                                    <template x-if="cell">
                                        <button
                                            type="button"
                                            @click="selectDay(cell.iso)"
                                            :class="isSelectedDay(cell.iso)
                                                ? 'bg-[#205438] text-[#FFFFFF] font-semibold rounded-[6px]'
                                                : (isInRange(cell.iso)
                                                    ? 'bg-[#EAF2EC] text-[#202923] rounded-[6px]'
                                                    : 'text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] rounded-[6px]')"
                                            class="w-8 h-8 mx-auto flex items-center justify-center transition"
                                            x-text="cell.day"
                                        ></button>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        {{-- Mode: Month --}}
        <template x-if="mode === 'month'">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <button type="button" @click="viewYear--" class="w-7 h-7 inline-flex items-center justify-center rounded-[6px] text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] transition" aria-label="Tahun sebelumnya">
                        <x-ui.icon name="angle-left" class="w-3.5 h-3.5" />
                    </button>
                    <span class="text-sm font-semibold text-[#202923] tabular-nums" x-text="viewYear"></span>
                    <button type="button" @click="viewYear++" class="w-7 h-7 inline-flex items-center justify-center rounded-[6px] text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] transition" aria-label="Tahun berikutnya">
                        <x-ui.icon name="angle-right" class="w-3.5 h-3.5" />
                    </button>
                </div>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <template x-for="(mLabel, idx) in months" :key="mLabel">
                        <button
                            type="button"
                            @click="selectMonth(idx)"
                            :class="startValue === `${viewYear}-${pad(idx + 1)}`
                                ? 'bg-[#205438] text-[#FFFFFF] font-semibold'
                                : 'text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438]'"
                            class="py-2 rounded-[6px] transition"
                            x-text="mLabel"
                        ></button>
                    </template>
                </div>
            </div>
        </template>

        {{-- Mode: Year --}}
        <template x-if="mode === 'year'">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <button type="button" @click="viewYear -= 12" class="w-7 h-7 inline-flex items-center justify-center rounded-[6px] text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] transition" aria-label="Dekade sebelumnya">
                        <x-ui.icon name="angle-left" class="w-3.5 h-3.5" />
                    </button>
                    <span class="text-sm font-semibold text-[#202923] tabular-nums" x-text="`${yearRangeStart} – ${yearRangeStart + 11}`"></span>
                    <button type="button" @click="viewYear += 12" class="w-7 h-7 inline-flex items-center justify-center rounded-[6px] text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438] transition" aria-label="Dekade berikutnya">
                        <x-ui.icon name="angle-right" class="w-3.5 h-3.5" />
                    </button>
                </div>
                <div class="grid grid-cols-3 gap-2 text-xs tabular-nums">
                    <template x-for="offset in 12" :key="offset">
                        <button
                            type="button"
                            @click="selectYear(yearRangeStart + offset - 1)"
                            :class="startValue === String(yearRangeStart + offset - 1)
                                ? 'bg-[#205438] text-[#FFFFFF] font-semibold'
                                : 'text-[#202923] hover:bg-[#EAF2EC] hover:text-[#205438]'"
                            class="py-2 rounded-[6px] transition"
                            x-text="yearRangeStart + offset - 1"
                        ></button>
                    </template>
                </div>
            </div>
        </template>
    </div>

    @if ($resolvedError)
        <p class="mt-1 font-sans text-[12px] text-[#C43D3D]">{{ $resolvedError }}</p>
    @endif
</div>
