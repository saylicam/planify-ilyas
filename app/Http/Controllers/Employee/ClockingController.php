<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Clocking;
use App\Models\Shift;
use App\Services\ClockingService;
use Illuminate\Http\Request;

class ClockingController extends Controller
{
    // POST /employee/shifts/{shift}/clock
    public function store(Request $request, Shift $shift)
    {
        $user = $request->user();

        // 1) Sécurité minimale : il faut que ce shift soit accepté & assigné à l'employé
        if (($shift->status ?? null) !== 'accepted' || ($shift->assigned_user_id ?? null) !== $user->id) {
            return back()->with('error', "Shift non assigné/accepté pour toi.");
        }

        // 2) Classifier sans bloquer (early/during/after)
        $class = ClockingService::classify($shift);

        // 3) Enregistrer le pointage (type = 'in' par défaut)
        Clocking::create([
            'user_id'       => $user->id,
            'shift_id'      => $shift->id,
            'type'          => 'in',
            'occurred_at'   => now(),
            'flag'          => $class['flag'],
            'delta_minutes' => $class['delta'],
            'meta'          => ['ip' => $request->ip()],
        ]);

        // 4) Feedback utilisateur
        $msg = match ($class['flag']) {
            'early'  => "Pointage enregistré (en avance de {$class['delta']} min).",
            'after'  => "Pointage enregistré (après le shift de {$class['delta']} min).",
            default  => "Pointage enregistré.",
        };

        return back()->with('success', $msg);
    }
}
