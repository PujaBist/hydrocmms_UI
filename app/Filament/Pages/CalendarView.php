<?php

namespace App\Filament\Pages;

use App\Models\ShiftTemplate;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;

class CalendarView extends Page
{
    protected static ?string $navigationLabel = 'Calendar View';
    protected static ?string $navigationGroup = 'Roster Management';
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?int $navigationSort = 38;

    protected static string $view = 'filament.pages.calendar-view';

    public ?int $year = null;
    public ?int $month = null;
    public ?string $selectedDate = null;

    public function mount(): void
    {
        $this->year = (int) request('year', now()->year);
        $this->month = (int) request('month', now()->month);
        $this->selectedDate = request('date');
    }

    public function getCalendarDays(): array
    {
        $firstDay = Carbon::create($this->year, $this->month, 1);
        $lastDay = $firstDay->clone()->endOfMonth();
        $startDate = $firstDay->clone()->startOfWeek(Carbon::SATURDAY);
        
        $days = [];
        $current = $startDate->clone();

        while ($current <= $lastDay || $current->weekOfYear === $lastDay->weekOfYear) {
            $days[] = $current->clone();
            $current->addDay();
        }

        return $days;
    }

    public function getStaffRequirementsForDate($date): array
    {
        $dateString = $date instanceof Carbon ? $date->toDateString() : $date;
        $dateObj = Carbon::parse($dateString);

        $templates = ShiftTemplate::where('is_active', true)
            ->where('start_date', '<=', $dateString)
            ->where('end_date', '>=', $dateString)
            ->with(['requirements.role'])
            ->get();

        $requirements = [];
        foreach ($templates as $template) {
            foreach ($template->requirements as $requirement) {
                // Count already assigned staff for this role and shift
                $assigned = 0;

                $requirements[] = [
                    'shift_id' => $template->id,
                    'shift_name' => $template->name,
                    'role_id' => $requirement->role_id,
                    'role_name' => $requirement->role->name,
                    'required' => $requirement->count,
                    'assigned' => $assigned,
                    'vacant' => $requirement->count - $assigned,
                    'start_time' => $template->start_time,
                    'end_time' => $template->end_time,
                ];
            }
        }

        return $requirements;
    }

    public function getDatesWithShifts(): array
    {
        $firstDay = Carbon::create($this->year, $this->month, 1);
        $lastDay = $firstDay->clone()->endOfMonth();

        $shiftsInMonth = ShiftTemplate::where('is_active', true)
            ->where('start_date', '<=', $lastDay->toDateString())
            ->where('end_date', '>=', $firstDay->toDateString())
            ->with('requirements')
            ->get();

        $datesWithShifts = [];
        $current = $firstDay->clone();
        while ($current <= $lastDay) {
            $hasShifts = false;
            foreach ($shiftsInMonth as $shift) {
                if ($current->between($shift->start_date, $shift->end_date)) {
                    $hasShifts = true;
                    break;
                }
            }
            if ($hasShifts) {
                $datesWithShifts[] = $current->toDateString();
            }
            $current->addDay();
        }

        return $datesWithShifts;
    }

    public function getPreviousMonth(): string
    {
        $date = Carbon::create($this->year, $this->month, 1)->subMonth();
        return route('filament.admin.pages.calendar-view', [
            'year' => $date->year,
            'month' => $date->month,
        ]);
    }

    public function getNextMonth(): string
    {
        $date = Carbon::create($this->year, $this->month, 1)->addMonth();
        return route('filament.admin.pages.calendar-view', [
            'year' => $date->year,
            'month' => $date->month,
        ]);
    }

    public function getMonthYear(): string
    {
        return Carbon::create($this->year, $this->month, 1)->format('F Y');
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}

