<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalsController extends Controller
{
    public function index()
    {
        // Demandes en attente
        $pending = Booking::with(['user','shift.site'])
            ->where('status', 0)
            ->orderByDesc('created_at')
            ->get();

        return view('approvals.index', compact('pending'));
    }

    public function approve(Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            // verrouille le shift pour éviter les courses critiques
            $shift = Shift::whereKey($booking->shift_id)->lockForUpdate()->first();

            $capacity  = max(1, (int) ($shift->capacity ?? 1));
            $confirmed = $shift->bookings()->where('status', 1)->count();

            // si on dépasse la capacité -> 409
            if ($confirmed >= $capacity) {
                abort(409, 'Capacité atteinte.');
            }

            // approuve cette demande
            $booking->update(['status' => 1]); // 1 = approved

            // si on vient d'atteindre la capacité, rejeter toutes les autres pending
            $confirmedAfter = $shift->bookings()->where('status', 1)->count();
            if ($confirmedAfter >= $capacity) {
                Booking::where('shift_id', $shift->id)
                    ->where('id', '!=', $booking->id)
                    ->where('status', 0) // pending
                    ->update(['status' => 2]); // rejected
            }
        });

        return back()->with('success', 'Demande approuvée.');
    }

    public function reject(Booking $booking)
    {
        $booking->update(['status' => 2]); // rejected
        return back()->with('success', 'Demande rejetée.');
    }
}
