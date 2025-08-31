<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Support\Facades\DB;

class MarketController extends Controller
{
    public function index()
    {
        // Shifts publiés, à venir
        $shifts = Shift::with(['site','bookings:id,shift_id,user_id,status'])
            ->where('status', 'published')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->get()
            ->map(function ($s) {
                $confirmed = $s->bookings->where('status', 1)->count();
                $s->remaining = max(0, ($s->capacity ?? 1) - $confirmed);
                $s->already_claimed = $s->bookings
                    ->where('user_id', auth()->id())
                    ->whereIn('status', [0,1]) // pending ou approved => on bloque le re-claim
                    ->isNotEmpty();
                return $s;
            });

        return view('market.index', compact('shifts'));
    }

    public function claim(Shift $shift)
    {
        DB::transaction(function () use ($shift) {
            $shift = Shift::whereKey($shift->id)->lockForUpdate()->first();

            // Empêcher doublon pending/approved
            $exists = $shift->bookings()
                ->where('user_id', auth()->id())
                ->whereIn('status', [0,1])
                ->exists();
            if ($exists) {
                abort(409, 'Déjà réclamé.');
            }

            // On crée une demande en pending (0)
            $shift->bookings()->create([
                'user_id' => auth()->id(),
                'status'  => 0, // pending
            ]);
        });

        return back()->with('success', 'Demande envoyée. En attente de validation.');
    }

    public function unclaim(Shift $shift)
    {
        // L’utilisateur peut annuler si c’est lui et que ce n’est pas déjà confirmé (au choix)
        $deleted = $shift->bookings()
            ->where('user_id', auth()->id())
            ->where('status', 0) // on laisse annuler seulement si pending
            ->delete();

        return back()->with($deleted ? 'success' : 'error', $deleted ? 'Demande annulée.' : 'Impossible d’annuler.');
    }
}
