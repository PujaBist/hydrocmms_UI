@php
    use Illuminate\Support\Carbon;
    $calendarDays = $this->getCalendarDays();
    $datesWithShifts = $this->getDatesWithShifts();
    $monthYear = $this->getMonthYear();
    $prevUrl = $this->getPreviousMonth();
    $nextUrl = $this->getNextMonth();
    $selectedDate = $this->selectedDate ? Carbon::parse($this->selectedDate) : null;
    $selectedRequirements = $selectedDate ? $this->getStaffRequirementsForDate($selectedDate) : [];
@endphp

<div class="h-screen flex flex-col bg-white overflow-hidden">
    {{-- Header with month navigation --}}
    <div class="flex items-center justify-center gap-8 p-6 border-b border-gray-200 flex-shrink-0">
        <a href="{{ $prevUrl }}" class="inline-flex items-center justify-center w-12 h-12 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <h2 class="text-3xl font-bold text-gray-900 min-w-[300px] text-center">{{ $monthYear }}</h2>
        <a href="{{ $nextUrl }}" class="inline-flex items-center justify-center w-12 h-12 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
    </div>

    {{-- Calendar Grid --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        <div class="overflow-auto flex-1">
            <table class="w-full h-full border-collapse">
                {{-- Weekday Headers --}}
                <thead>
                    <tr class="h-16">
                        @foreach(['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'] as $day)
                            <th class="p-4 text-center font-bold text-gray-800 bg-gray-100 border border-gray-300 text-lg">
                                {{ $day }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                {{-- Calendar Days --}}
                <tbody>
                    @for ($i = 0; $i < count($calendarDays); $i += 7)
                        <tr class="flex-1">
                            @for ($j = 0; $j < 7; $j++)
                                @php
                                    $day = $calendarDays[$i + $j] ?? null;
                                    $isCurrentMonth = $day && $day->month == $this->month;
                                    $isToday = $day && $day->toDateString() === now()->toDateString();
                                    $hasShifts = $day && in_array($day->toDateString(), $datesWithShifts);
                                    $dayRequirements = $day ? $this->getStaffRequirementsForDate($day) : [];
                                    $totalVacant = collect($dayRequirements)->sum('vacant');
                                    $isSelected = $selectedDate && $day && $day->toDateString() === $selectedDate->toDateString();
                                    $dayUrl = $day ? route('filament.admin.pages.calendar-view', ['year' => $this->year, 'month' => $this->month, 'date' => $day->toDateString()]) : '#';
                                @endphp
                                <td class="flex-1 border-2 border-gray-300 p-4 align-top cursor-pointer transition overflow-hidden {{ !$isCurrentMonth ? 'bg-gray-50' : 'hover:bg-gray-50' }} {{ $isToday ? 'bg-blue-50' : '' }} {{ $isSelected ? 'bg-blue-100' : '' }}">
                                    <a href="{{ $dayUrl }}" class="block h-full no-underline text-inherit">
                                        <div class="flex flex-col h-full">
                                            {{-- Date Header --}}
                                            <div class="flex justify-between items-center mb-3 pb-3 border-b-2 border-gray-200">
                                                <span class="text-2xl font-bold {{ $isCurrentMonth ? 'text-gray-900' : 'text-gray-400' }}">
                                                    {{ $day?->day }}
                                                </span>
                                                @if($isToday)
                                                    <span class="inline-block px-3 py-1 bg-blue-600 text-white text-xs rounded font-bold whitespace-nowrap">Today</span>
                                                @elseif($hasShifts)
                                                    <span class="inline-block px-3 py-1 bg-green-500 text-white text-xs rounded font-bold whitespace-nowrap">Active</span>
                                                @endif
                                            </div>

                                            {{-- Shift Summary --}}
                                            @if($hasShifts && count($dayRequirements) > 0)
                                                <div class="flex-1 space-y-2 text-sm">
                                                    <div class="text-gray-700 font-semibold">
                                                        Shifts: {{ count(collect($dayRequirements)->groupBy('shift_name')) }}
                                                    </div>
                                                    <div>
                                                        @if($totalVacant > 0)
                                                            <span class="inline-block px-3 py-1 bg-red-100 text-red-700 rounded font-bold whitespace-nowrap">{{ $totalVacant }} Vacant</span>
                                                        @else
                                                            <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded font-bold whitespace-nowrap">Full</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </a>
                                </td>
                            @endfor
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function updateFilterUrl(shiftId) {
        const currentUrl = new URL(window.location);
        if (shiftId) {
            currentUrl.searchParams.set('shift_id', shiftId);
        } else {
            currentUrl.searchParams.delete('shift_id');
        }
        return currentUrl.toString();
    }
</script>


