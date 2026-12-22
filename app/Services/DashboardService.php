<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\TransportRequest;
use App\Models\Trip;

class DashboardService
{
    /**
     * Сводка по заявкам и рейсам.
     *
     * @return array{
     *     requests_by_status: array<string, int>,
     *     active_trips: int,
     *     overdue_count: int,
     *     total_requests: int
     * }
     */
    public function summary(): array
    {
        $countsByStatus = TransportRequest::query()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $activeTrips = Trip::query()
            ->whereIn('status', ['assigned', 'started'])
            ->count();

        $overdueCount = TransportRequest::query()
            ->where('requested_delivery_at', '<', now())
            ->whereNotIn('status', ['delivered', 'closed', 'cancelled'])
            ->count();

        return [
            'requests_by_status' => $countsByStatus,
            'active_trips' => $activeTrips,
            'overdue_count' => $overdueCount,
            'total_requests' => array_sum($countsByStatus),
        ];
    }
}
