<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\IncidentUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class IncidentController extends Controller
{
    // EMPLOYEE: VIEW BARANGAY INCIDENTS
    public function employeeIndex(): View
    {
        $incidents = Incident::with('barangay')
            ->where('barangay_id', auth()->user()->barangay_id)
            ->latest()
            ->paginate(10);

        return view('employee.incidents.index', compact('incidents'));
    }

    // EMPLOYEE: TRACK INCIDENT STATUS
    public function employeeStatus(): View
    {
        $incidents = Incident::with([
            'barangay',
            'updates' => function ($query) {
                $query->latest();
            },
        ])
            ->where('barangay_id', auth()->user()->barangay_id)
            ->latest()
            ->paginate(10);

        return view('employee.incidents.status', compact('incidents'));
    }

    // EMPLOYEE: SHOW INCIDENT FORM
    public function create(): View
    {
        abort_unless(
            auth()->user()->barangay_id,
            403,
            'Your account has no assigned Barangay.'
        );

        return view('employee.incidents.create');
    }

    // EMPLOYEE: SUBMIT INCIDENT
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        abort_unless(
            $user->barangay_id,
            403,
            'Your account has no assigned Barangay.'
        );

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'incident_type' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'severity' => ['required', 'in:low,medium,high,critical'],
        ]);

        DB::transaction(function () use ($validated, $user) {

            $incident = Incident::create([
                'report_number' => 'INC-' . now()->format('Ymd') . '-'
                    . strtoupper(Str::random(6)),
                'title' => $validated['title'],
                'description' => $validated['description'],
                'incident_type' => $validated['incident_type'],
                'location' => $validated['location'],
                'severity' => $validated['severity'],
                'status' => 'reported',
                'barangay_id' => $user->barangay_id,
                'reported_by' => $user->id,
                'reported_at' => now(),
            ]);

            IncidentUpdate::create([
                'incident_id' => $incident->id,
                'updated_by' => $user->id,
                'previous_status' => null,
                'new_status' => 'reported',
                'remarks' => 'Initial incident report submitted.',
            ]);
        });

        return redirect()
            ->route('employee.incidents.index')
            ->with('success', 'Incident report submitted successfully.');
    }

    // EMPLOYEE: CHECK INCIDENT OWNERSHIP AND EDIT PERMISSION
    private function findEmployeeIncident(Incident $incident): Incident
    {
        abort_unless(
            (int) $incident->barangay_id ===
            (int) auth()->user()->barangay_id,
            403,
            'You cannot modify incidents from another Barangay.'
        );

        abort_unless(
            $incident->status === 'reported',
            403,
            'Only incidents with Reported status can be edited or deleted.'
        );

        return $incident;
    }

    // EMPLOYEE: SHOW EDIT FORM
    public function edit(Incident $incident): View
    {
        $incident = $this->findEmployeeIncident($incident);

        return view('employee.incidents.edit', compact('incident'));
    }

    // EMPLOYEE: UPDATE INCIDENT
    public function update(Request $request, Incident $incident): RedirectResponse
    {
        $incident = $this->findEmployeeIncident($incident);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'incident_type' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'severity' => ['required', 'in:low,medium,high,critical'],
        ]);

        $incident->update($validated);

        return redirect()
            ->route('employee.incidents.show', $incident)
            ->with('success', 'Incident report updated successfully.');
    }

    // EMPLOYEE: DELETE INCIDENT
    public function destroy(Incident $incident): RedirectResponse
    {
        $incident = $this->findEmployeeIncident($incident);

        $incident->delete();

        return redirect()
            ->route('employee.incidents.index')
            ->with('success', 'Incident report deleted successfully.');
    }

    // EMPLOYEE: VIEW INCIDENT DETAILS
    public function employeeShow(Incident $incident): View
    {
        abort_unless(
            (int) $incident->barangay_id ===
            (int) auth()->user()->barangay_id,
            403,
            'You cannot access incidents from another Barangay.'
        );

        $incident->load([
            'barangay',
            'reporter',
            'updates.updater'
        ]);

        return view('employee.incidents.show', compact('incident'));
    }

    // ADMIN: VIEW ALL INCIDENTS
    public function adminIndex(): View
    {
        $incidents = Incident::with([
            'barangay',
            'reporter'
        ])
            ->latest()
            ->paginate(10);

        return view('admin.incidents.index', compact('incidents'));
    }

    // ADMIN: VIEW INCIDENT DETAILS
    public function adminShow(Incident $incident): View
    {
        $incident->load([
            'barangay',
            'reporter',
            'updates.updater'
        ]);

        return view('admin.incidents.show', compact('incident'));
    }


    // ADMIN: VIEW ALL INCIDENT UPDATE HISTORY
    public function adminUpdates(): View
    {
        $updates = IncidentUpdate::with([
            'incident' => function ($query) {
                $query->withTrashed()->with([
                    'barangay',
                    'reporter',
                ]);
            },
            'updater',
        ])
            ->latest()
            ->paginate(15);

        return view('admin.updates.index', compact('updates'));
    }

    // ADMIN: VIEW INCIDENT MONITORING OVERVIEW
    public function adminMonitoring(): View
    {
        $totalIncidents = Incident::count();

        $statusCounts = Incident::selectRaw(
            'status, COUNT(*) as total'
        )
            ->groupBy('status')
            ->pluck('total', 'status');

        $severityCounts = Incident::selectRaw(
            'severity, COUNT(*) as total'
        )
            ->groupBy('severity')
            ->pluck('total', 'severity');

        $barangayBreakdown = Incident::selectRaw(
            'barangay_id, COUNT(*) as total'
        )
            ->with('barangay')
            ->groupBy('barangay_id')
            ->orderByDesc('total')
            ->get();

        return view('admin.monitoring.index', compact(
            'totalIncidents',
            'statusCounts',
            'severityCounts',
            'barangayBreakdown'
        ));
    }

    // ADMIN: UPDATE INCIDENT STATUS
    public function updateStatus(
        Request $request,
        Incident $incident
    ): RedirectResponse {

        $validated = $request->validate([
            'status' => [
                'required',
                'in:verified,responding,resolved,closed'
            ],
            'remarks' => [
                'required',
                'string',
                'max:2000'
            ],
        ]);

        DB::transaction(function () use (
            $validated,
            $incident
        ) {

            // Lock the incident while processing the transition.
            $incident = Incident::whereKey($incident->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Define the only permitted next status.
            $allowedTransitions = [
                'reported' => 'verified',
                'verified' => 'responding',
                'responding' => 'resolved',
                'resolved' => 'closed',
            ];

            $currentStatus = $incident->status;
            $newStatus = $validated['status'];

            // Prevent skipping, repeating, or reversing statuses.
            if (
                !isset($allowedTransitions[$currentStatus]) ||
                $allowedTransitions[$currentStatus] !== $newStatus
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Invalid status transition. Follow the required incident workflow.',
                ]);
            }

            // Save the new status.
            $incident->status = $newStatus;

            // Record the date when the incident is resolved.
            if ($newStatus === 'resolved') {
                $incident->resolved_at = now();
            }

            $incident->save();

            // Save the permanent status history.
            IncidentUpdate::create([
                'incident_id' => $incident->id,
                'updated_by' => auth()->id(),
                'previous_status' => $currentStatus,
                'new_status' => $newStatus,
                'remarks' => $validated['remarks'],
            ]);
        });

        return redirect()
            ->route('admin.incidents.show', $incident)
            ->with('success', 'Incident status updated successfully.');
    }
}