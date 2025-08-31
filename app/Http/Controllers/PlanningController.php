<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shift;
use Carbon\Carbon;

class PlanningController extends Controller
{
    public function __invoke(Request $request)
    {
        // view = 'week' (défaut) ou 'month'
        $view = $request->query('view', 'week');

        if ($view === 'month') {
            // Mois courant (ou param ?start=YYYY-MM-DD)
            $month = Carbon::parse($request->query('start', now()))->startOfMonth();

            // On montre le mois "plein" (du lundi de la 1re semaine au dimanche de la dernière)
            $rangeStart = $month->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
            $rangeEnd   = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

            $shifts = Shift::with([
                    'site',
                    'bookings' => function ($q) {
                        $q->where('status', 1)->with('user'); // approuvés + user
                    },
                ])
                ->whereBetween('starts_at', [$rangeStart, $rangeEnd])
                ->orderBy('starts_at')
                ->get();

            return view('planning.index', [
                'view'       => 'month',
                'month'      => $month,      // premier jour du mois
                'rangeStart' => $rangeStart, // début affiché (lundi)
                'rangeEnd'   => $rangeEnd,   // fin affichée (dimanche)
                'shifts'     => $shifts,
            ]);
        }

        // ---- Vue semaine (défaut) ----
        $start = Carbon::parse($request->query('start', now()))->startOfWeek(Carbon::MONDAY);
        $end   = $start->copy()->endOfWeek(Carbon::SUNDAY);

        $shifts = Shift::with([
                'site',
                'bookings' => function ($q) {
                    $q->where('status', 1)->with('user'); // approuvés + user
                },
            ])
            ->whereBetween('starts_at', [$start, $end])
            ->orderBy('starts_at')
            ->get();

        return view('planning.index', [
            'view'  => 'week',
            'start' => $start,
            'end'   => $end,
            'shifts'=> $shifts,
        ]);
    }
}
