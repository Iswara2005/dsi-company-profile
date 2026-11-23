<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ActivityAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilterActivityLogRequest;
use App\Services\ActivityLogService;
use App\Services\DashboardService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService,
        private ActivityLogService $activityLogService,
    ) {}

    public function index(FilterActivityLogRequest $request): View
    {
        $action = $request->validated('action');
        $logs = $this->activityLogService->paginate($action)->withQueryString();

        return view('admin.dashboard', [
            'today' => $this->dashboardService->today(),
            'stats' => $this->dashboardService->stats(),
            'logs' => $logs,
            'groups' => $this->activityLogService->groupByDay($logs->getCollection()),
            'counts' => $this->activityLogService->actionCounts(),
            'tabs' => ActivityAction::options(),
            'active' => $action,
        ]);
    }
}
