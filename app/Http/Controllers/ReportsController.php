<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class ReportsController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();
        $isManager = $user->hasRole(['Manager','Admin']);

        // Période : week | month
        $view = request('view', 'week');
        if ($view === 'month') {
            $month = Carbon::parse(request('start', now()))->startOfMonth();
            $start = $month->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
            $end   = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);
        } else {
            $start = Carbon::parse(request('start', now()))->startOfWeek(Carbon::MONDAY);
            $end   = $start->copy()->endOfWeek(Carbon::SUNDAY);
            $month = null;
        }

        // Shifts de période
        $shifts = Shift::with([
                'site',
                'bookings' => fn($q) => $q->where('status', 1)->with('user'),
            ])
            ->whereBetween('starts_at', [$start, $end])
            ->orderBy('starts_at')
            ->get();

        // Bookings approuvées globales
        $approvedAll = Booking::with(['shift.site','user'])
            ->where('status', 1)
            ->whereHas('shift', fn($q) => $q->whereBetween('starts_at', [$start, $end]))
            ->get();

        // Bookings approuvées du user courant
        $approvedMine = $approvedAll->where('user_id', $user->id)->values();

        // ---- Heures bar chart ----
        if ($isManager) {
            // global : heures par utilisateur
            $hoursPerUser = $approvedAll
                ->groupBy(fn($b) => optional($b->user)->name ?? '—')
                ->map(fn(Collection $items) => $items->sum(function ($b) {
                    $s = $b->shift; if (!$s) return 0;
                    return Carbon::parse($s->starts_at)->diffInMinutes(Carbon::parse($s->ends_at))/60;
                }))
                ->sortDesc()
                ->take(12);
            $hoursPerUser_labels = $hoursPerUser->keys()->values();
            $hoursPerUser_data   = $hoursPerUser->values();
            $barTitle = 'Heures par utilisateur';
            $barNote  = 'Top 12';
        } else {
            // employé : mes heures
            $myHours = $approvedMine->sum(function ($b) {
                $s = $b->shift; if (!$s) return 0;
                return Carbon::parse($s->starts_at)->diffInMinutes(Carbon::parse($s->ends_at))/60;
            });
            $hoursPerUser_labels = [$user->name];
            $hoursPerUser_data   = [round($myHours, 1)];
            $barTitle = 'Mes heures approuvées';
            $barNote  = null;
        }

        // ---- Occupation (globale pour tous) ----
        $totalSlots = $shifts->sum(fn($s) => max(1, (int)($s->capacity ?? 1)));
        $takenSlots = $approvedAll->count();
        $freeSlots  = max(0, $totalSlots - $takenSlots);
        $occupancy  = $totalSlots > 0 ? round($takenSlots / $totalSlots * 100) : 0;

        // ---- Répartition ----
        $source = $isManager ? $approvedAll : $approvedMine;

        $bySite = $source
            ->groupBy(fn($b) => optional($b->shift?->site)->name ?? '—')
            ->map(fn(Collection $items) => $items->sum(function ($b) {
                $s = $b->shift; if (!$s) return 0;
                return Carbon::parse($s->starts_at)->diffInMinutes(Carbon::parse($s->ends_at))/60;
            }))
            ->sortDesc();

        $byRole = $source
            ->groupBy(fn($b) => $b->shift?->role ?? '—')
            ->map(fn(Collection $items) => $items->sum(function ($b) {
                $s = $b->shift; if (!$s) return 0;
                return Carbon::parse($s->starts_at)->diffInMinutes(Carbon::parse($s->ends_at))/60;
            }))
            ->sortDesc();

        // Navigation
        if ($view === 'month') {
            $prevStart = $month->copy()->subMonth()->startOfMonth()->toDateString();
            $nextStart = $month->copy()->addMonth()->startOfMonth()->toDateString();
        } else {
            $prevStart = $start->copy()->subWeek()->toDateString();
            $nextStart = $start->copy()->addWeek()->toDateString();
        }

        return view('reports.index', [
            'view'        => $view,
            'start'       => $start,
            'end'         => $end,
            'month'       => $month,
            'isManager'   => $isManager,

            // bar chart
            'barTitle'    => $barTitle,
            'barNote'     => $barNote,
            'hoursPerUser_labels' => $hoursPerUser_labels,
            'hoursPerUser_data'   => $hoursPerUser_data,

            // occupancy
            'occupancy_labels'    => ['Pris', 'Restant'],
            'occupancy_data'      => [$takenSlots, $freeSlots],
            'occupancy_percent'   => $occupancy,
            'totalSlots'          => $totalSlots,
            'takenSlots'          => $takenSlots,

            // distributions
            'bySite_labels'       => $bySite->keys()->values(),
            'bySite_data'         => $bySite->values(),
            'byRole_labels'       => $byRole->keys()->values(),
            'byRole_data'         => $byRole->values(),

            // nav
            'prevStart' => $prevStart,
            'nextStart' => $nextStart,
        ]);
    }
}
