<?php

namespace App\Services;

use App\Models\PreventiveWorkOrder;
use App\Models\CorrectiveWorkOrder;
use Illuminate\Support\Collection;

class WorkOrderSearchService
{
    public function search(string $query): array
    {
        $query = trim($query);
        
        if (empty($query)) {
            return [];
        }

        // Search Preventive Work Orders
        $preventive = PreventiveWorkOrder::where(function ($q) use ($query) {
            $q->where('comments', 'like', "%{$query}%")
                ->orWhere('rejection_reason', 'like', "%{$query}%")
                ->orWhereHas('template', function ($nested) use ($query) {
                    $nested->where('title', 'like', "%{$query}%")
                           ->orWhere('description', 'like', "%{$query}%");
                });
        })
            ->with('template')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => 'Preventive',
                    'title' => $item->template?->title ?? 'N/A',
                    'status' => $item->status,
                    'date' => $item->schedule_start_date?->format('M d, Y') ?? 'N/A',
                    'url' => "/admin/preventive-work-orders/{$item->id}/view",
                ];
            })->toArray();

        // Search Corrective Work Orders
        $corrective = CorrectiveWorkOrder::where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->orWhere('status', 'like', "%{$query}%")
                ->orWhereHas('observedBy', function ($nested) use ($query) {
                    $nested->where('name', 'like', "%{$query}%");
                })
                ->orWhereHas('assignedTo', function ($nested) use ($query) {
                    $nested->where('name', 'like', "%{$query}%");
                });
        })
            ->with('observedBy', 'assignedTo')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => 'Corrective',
                    'title' => $item->title,
                    'status' => $item->status,
                    'date' => $item->fault_date?->format('M d, Y') ?? 'N/A',
                    'url' => "/admin/corrective-work-orders/{$item->id}/view",
                ];
            })->toArray();

        return array_merge($preventive, $corrective);
    }
}

