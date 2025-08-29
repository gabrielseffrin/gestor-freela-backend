<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Project;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardService
{

    private function getUser(): ?\Illuminate\Contracts\Auth\Authenticatable
    {
        return $user = auth()->user();
    }

    private function activeProjectsCount(): int
    {
        return Project::where('user_id', $this->getUser()->id)
            ->where('status', 'ativo')
            ->count();
    }

    private function hoursWeek(): string
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $totalSecondThisWeek = TimeEntry::where('user_id', $this->getUser()->id)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->sum(DB::raw('TIMESTAMPDIFF(SECOND, start_time, end_time)'));

        $hoursThisWeek = floor($totalSecondThisWeek / 3600);
        $minutesThisWeek = floor(($totalSecondThisWeek % 3600) / 60);

        return $hoursThisWeek . 'h' . $minutesThisWeek . 'm';
    }

    private function billingHours(): float
    {
        return Invoice::where('user_id', $this->getUser()->id)
            ->where('status', ['draft', 'send'])
            ->sum('amount');
    }
    public function getDashboardData(): array
    {
        return [
            'activeProjectsCount' => $this->activeProjectsCount(),
            'hoursThisWeek' => $this->hoursWeek(),
            'pendingRevenue' => $this->billingHours(),
        ];
    }
}
