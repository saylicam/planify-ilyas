<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\Booking;
use App\Models\User;
use App\Models\Site;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        // ----- Vue calendrier du dashboard : week (defaut) | month -----
        $view = request('view', 'week');

        if ($view === 'month') {
            $month = Carbon::parse(request('start', now()))->startOfMonth();
            $rangeStart = $month->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
            $rangeEnd   = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

            // Shifts pour calendrier mensuel
            $calendarShifts = Shift::with(['site','bookings' => fn($q) => $q->where('status',1)->with('user')])
                ->whereBetween('starts_at', [$rangeStart, $rangeEnd])
                ->orderBy('starts_at')
                ->get();

            // KPIs : on garde la semaine courante pour la lisibilité
            $weekStart = Carbon::now()->startOfWeek(Carbon::MONDAY);
            $weekEnd   = Carbon::now()->endOfWeek(Carbon::SUNDAY);
        } else {
            // Semaine (navigable)
            $weekStart = Carbon::parse(request('start', now()))->startOfWeek(Carbon::MONDAY);
            $weekEnd   = $weekStart->copy()->endOfWeek(Carbon::SUNDAY);

            // Shifts pour calendrier hebdo
            $calendarShifts = Shift::with(['site','bookings' => fn($q) => $q->where('status',1)->with('user')])
                ->whereBetween('starts_at', [$weekStart, $weekEnd])
                ->orderBy('starts_at')
                ->get();

            $month = null; $rangeStart = null; $rangeEnd = null;
        }

        // ----- KPIs -----
        $myApprovedBookings = Booking::with('shift')
            ->where('user_id', $user->id)
            ->where('status', 1)
            ->whereHas('shift', fn ($q) => $q->whereBetween('starts_at', [$weekStart, $weekEnd]))
            ->get();

        $myApprovedHours = $myApprovedBookings->sum(function ($b) {
            $s = $b->shift;
            if (!$s) return 0;
            return Carbon::parse($s->starts_at)->diffInMinutes(Carbon::parse($s->ends_at)) / 60;
        });

        $openShiftsCount = Shift::with('bookings')
            ->where('status', 'published')
            ->where('starts_at', '>=', now())
            ->get()
            ->filter(function ($s) {
                $cap = max(1, (int) ($s->capacity ?? 1));
                $approved = $s->bookings->where('status', 1)->count();
                return ($cap - $approved) > 0;
            })->count();

        $membersCount = User::count();

        // ----- Listes -----
        $myNextShifts = Booking::with(['shift.site'])
            ->where('user_id', $user->id)
            ->where('bookings.status', 1)
            ->whereHas('shift', fn($q) => $q->where('starts_at', '>=', now()))
            ->join('shifts', 'bookings.shift_id', '=', 'shifts.id')
            ->orderBy('shifts.starts_at')
            ->select('bookings.*')
            ->limit(5)
            ->get();

        $openShifts = Shift::with(['site','bookings'])
            ->where('status', 'published')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get()
            ->filter(function ($s) {
                $cap = max(1, (int) ($s->capacity ?? 1));
                $approved = $s->bookings->where('status', 1)->count();
                return ($cap - $approved) > 0;
            })
            ->take(5)
            ->values();

        // Pour la semaine, on prépare la liste des jours
        $weekDays = $view === 'week'
            ? collect(range(0,6))->map(fn($i) => $weekStart->copy()->addDays($i))
            : collect();

        // ----- PINs du jour (Manager/Admin uniquement) -----
        $pins = collect();
        if (method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['Manager', 'Admin'])) {
            // Ici on affiche tous les sites (si tu as une relation user->sites(), utilise-la à la place)
            $sites = Site::query()->orderBy('name')->get();
            $pins = $sites->map(fn (Site $site) => [
                'id'   => $site->id,
                'name' => $site->name,
                'pin'  => $site->pinToday(),
            ]);
        }

        return view('dashboard', compact(
            'view',
            'weekStart','weekEnd','weekDays',
            'month','rangeStart','rangeEnd',
            'calendarShifts',
            'myApprovedHours','openShiftsCount','membersCount',
            'myNextShifts','openShifts',
            'pins'
        ));
    }
}
