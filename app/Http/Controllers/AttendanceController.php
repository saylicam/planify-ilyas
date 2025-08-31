<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Shift;
use App\Models\User;
use App\Support\RayonPin;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ShiftClocked;

class AttendanceController extends Controller
{
    /**
     * Démarrer (clock in) avec PIN
     * - Autorisé même hors fenêtre (on l’indique juste dans le message)
     * - Envoie une notification aux Managers/Admin
     */
    public function clockIn(Request $request, Shift $shift)
    {
        $data = $request->validate(['pin' => 'required|string|size:6']);

        // 1) Le shift est-il approuvé pour l'utilisateur ?
        $hasApproved = $shift->bookings()
            ->where('user_id', auth()->id())
            ->where('status', 1)
            ->exists();

        if (!$hasApproved) {
            return back()->with('error', "Shift non approuvé pour vous.");
        }

        // 2) Vérif PIN du jour (rayon)
        $pinToday = RayonPin::today($shift->site);
        if ($data['pin'] !== $pinToday) {
            return back()->with('error', "PIN invalide pour ce rayon.");
        }

        // 3) Récupère/Crée l'attendance
        $att = Attendance::firstOrCreate(
            ['user_id' => auth()->id(), 'shift_id' => $shift->id],
            ['source' => 'pin']
        );

        // 4) Déjà pointé ?
        if ($att->clock_in) {
            return back()->with('error', "Ce shift est déjà démarré.");
        }

        // 5) Enregistre l'entrée (même hors fenêtre)
        $now = Carbon::now();
        $att->clock_in = $now;
        $att->save();

        // Info "hors créneau" (sans bloquer)
        $early   = $shift->starts_at->copy()->subMinutes(15);
        $late    = $shift->ends_at->copy()->addHours(2);
        $outside = ! $now->betweenIncluded($early, $late);
        $msg     = $outside ? "Pointage d’entrée enregistré (hors créneau)." : "Pointage d’entrée enregistré.";

        // 6) 🔔 Notification aux Managers/Admin
        $delta = null; // + = retard, - = avance
        if ($shift->starts_at) {
            // positif si en retard, négatif si en avance
            $delta = $shift->starts_at->diffInMinutes($now, false);
        }

        $recipients = User::role(['Manager', 'Admin'])->get();
        if ($recipients->isNotEmpty()) {
            Notification::send(
                $recipients,
                new ShiftClocked(auth()->user(), $shift, 'in', $now, $delta)
            );
        }

        return back()->with('success', $msg);
    }

    /**
     * Terminer (clock out) avec PIN
     * - Autorisé même sans entrée (on crée une entrée “à la volée”)
     * - Autorisé hors fenêtre (on l’indique juste)
     * - Envoie une notification aux Managers/Admin
     */
    public function clockOut(Request $request, Shift $shift)
    {
        $data = $request->validate(['pin' => 'required|string|size:6']);


        // 1) Shift approuvé ?
        $hasApproved = $shift->bookings()
            ->where('user_id', auth()->id())
            ->where('status', 1)
            ->exists();

        if (!$hasApproved) {
            return back()->with('error', "Shift non approuvé pour vous.");
        }

        // 2) Vérif PIN du jour
        $pinToday = RayonPin::today($shift->site);
        if ($data['pin'] !== $pinToday) {
            return back()->with('error', "PIN invalide pour ce rayon.");
        }

        // 3) Récupère/Crée l'attendance
        $att = Attendance::firstOrCreate(
            ['user_id' => auth()->id(), 'shift_id' => $shift->id],
            ['source' => 'pin']
        );

        // 4) Déjà terminé ?
        if ($att->clock_out) {
            return back()->with('error', "Ce shift est déjà terminé.");
        }

        // 5) Si pas d'entrée, on en crée une à la volée (pour ne pas bloquer la sortie)
        if (!$att->clock_in) {
            $att->clock_in = Carbon::now();
        }

        // 6) Enregistre la sortie (même hors fenêtre)
        $now = Carbon::now();
        $att->clock_out = $now;
        $att->save();

        $early   = $shift->starts_at->copy()->subMinutes(15);
        $late    = $shift->ends_at->copy()->addHours(2);
        $outside = ! $now->betweenIncluded($early, $late);
        $msg     = $outside ? "Pointage de sortie enregistré (hors créneau)." : "Pointage de sortie enregistré.";

        // 7) 🔔 Notification aux Managers/Admin
        $delta = null; // + = en retard de sortie, - = en avance
        if ($shift->ends_at) {
            $delta = $shift->ends_at->diffInMinutes($now, false);
        }

        $recipients = User::role(['Manager', 'Admin'])->get();
        if ($recipients->isNotEmpty()) {
            Notification::send(
                $recipients,
                new ShiftClocked(auth()->user(), $shift, 'out', $now, $delta)
            );
        }

        return back()->with('success', $msg);
    }
}
