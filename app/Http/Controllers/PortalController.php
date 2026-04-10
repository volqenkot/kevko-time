<?php

namespace App\Http\Controllers;

use App\Enums\LeaveRequestStatus;
use App\Models\Employee;
use App\Services\TimeTrackingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Fortify\Fortify;

class PortalController extends Controller
{
    public function __construct(
        private TimeTrackingService $timeTracking,
    ) {}

    public function twoFactorSetup(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user === null) {
            abort(403);
        }

        if ($user->hasEnabledTwoFactorAuthentication()) {
            return redirect()->route('portal.dashboard');
        }

        $qrSvg = null;
        $recoveryCodes = [];
        $secretPlain = null;

        if ($user->two_factor_secret !== null) {
            $qrSvg = $user->twoFactorQrCodeSvg();
            try {
                $secretPlain = Fortify::currentEncrypter()->decrypt($user->two_factor_secret);
            } catch (\Throwable) {
                $secretPlain = null;
            }
            if ($user->two_factor_recovery_codes !== null) {
                try {
                    $recoveryCodes = $user->recoveryCodes();
                } catch (\Throwable) {
                    $recoveryCodes = [];
                }
            }
        }

        return view('portal.two-factor-setup', [
            'user' => $user,
            'qrSvg' => $qrSvg,
            'recoveryCodes' => $recoveryCodes,
            'secretPlain' => $secretPlain,
            'pendingConfirmation' => $user->two_factor_secret !== null && $user->two_factor_confirmed_at === null,
        ]);
    }

    public function dashboard(Request $request): View
    {
        $employee = $this->resolveEmployee($request);

        if ($employee === null) {
            return view('portal.no-employee');
        }

        $year = (int) now()->year;
        $month = (int) now()->month;
        $netMin = $employee->netWorkMinutesInMonth($year, $month);
        $plannedMin = $employee->plannedShiftMinutesInMonth($year, $month);

        $requests = $employee->leaveRequests()
            ->orderByDesc('created_at')
            ->limit(12)
            ->get();

        $log = $employee->currentWorkLog();
        $state = 'clocked_out';
        if ($log !== null) {
            $state = $log->onPause() ? 'pause' : 'clocked_in';
        }

        return view('portal.dashboard', [
            'employee' => $employee,
            'state' => $state,
            'pause_started_at' => $log?->pause_started_at,
            'accumulated_pause_minutes' => (int) ($log?->pause_duration_minutes ?? 0),
            'month_hours' => round($netMin / 60, 2),
            'planned_hours' => round($plannedMin / 60, 2),
            'variance_hours' => round(($netMin - $plannedMin) / 60, 2),
            'vacation_remaining' => $employee->remainingVacationDays($year),
            'vacation_entitlement' => (float) ($employee->vacation_days_entitlement ?? 25),
            'pending_leave_count' => $employee->pendingLeaveRequestsCount(),
            'requests' => $requests->map(fn ($r) => [
                'start' => $r->start_date->format('d.m.Y'),
                'end' => $r->end_date->format('d.m.Y'),
                'status' => $r->status->value,
                'status_label' => match ($r->status) {
                    LeaveRequestStatus::Pending => 'Ausstehend',
                    LeaveRequestStatus::Approved => 'Genehmigt',
                    LeaveRequestStatus::Rejected => 'Abgelehnt',
                },
            ])->values()->all(),
        ]);
    }

    public function profile(Request $request): View
    {
        return view('portal.profile', [
            'user' => $request->user(),
        ]);
    }

    public function clockIn(Request $request): RedirectResponse
    {
        $employee = $this->requireEmployee($request);
        try {
            $this->timeTracking->clockIn($employee);
        } catch (\RuntimeException $e) {
            return back()->withErrors(['action' => $e->getMessage()]);
        }

        return back();
    }

    public function clockOut(Request $request): RedirectResponse
    {
        $employee = $this->requireEmployee($request);
        $log = $employee->currentWorkLog();
        if ($log === null) {
            return back()->withErrors(['action' => 'Nicht eingestochen.']);
        }
        try {
            $this->timeTracking->clockOut($log);
        } catch (\RuntimeException $e) {
            return back()->withErrors(['action' => $e->getMessage()]);
        }

        return back();
    }

    public function pauseStart(Request $request): RedirectResponse
    {
        $employee = $this->requireEmployee($request);
        $log = $employee->currentWorkLog();
        if ($log === null) {
            return back()->withErrors(['action' => 'Nicht eingestochen.']);
        }
        try {
            $this->timeTracking->startPause($log);
        } catch (\RuntimeException $e) {
            return back()->withErrors(['action' => $e->getMessage()]);
        }

        return back();
    }

    public function pauseEnd(Request $request): RedirectResponse
    {
        $employee = $this->requireEmployee($request);
        $log = $employee->currentWorkLog();
        if ($log === null) {
            return back()->withErrors(['action' => 'Nicht eingestochen.']);
        }
        try {
            $this->timeTracking->endPause($log);
        } catch (\RuntimeException $e) {
            return back()->withErrors(['action' => $e->getMessage()]);
        }

        return back();
    }

    public function storeLeaveRequest(Request $request): RedirectResponse
    {
        $employee = $this->requireEmployee($request);
        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $employee->leaveRequests()->create([
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'status' => LeaveRequestStatus::Pending,
        ]);

        return back()->with('leave_ok', true);
    }

    private function resolveEmployee(Request $request): ?Employee
    {
        $user = $request->user();
        if ($user === null) {
            return null;
        }

        return Employee::query()->where('user_id', $user->id)->with('user')->first();
    }

    private function requireEmployee(Request $request): Employee
    {
        $employee = $this->resolveEmployee($request);
        if ($employee === null) {
            abort(404);
        }

        return $employee;
    }
}
