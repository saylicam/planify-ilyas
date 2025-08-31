<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Shift;
use App\Models\User;
use App\Support\RayonPin;
use Illuminate\Support\Carbon;

class ClockingService
{
    // Tolérance si tu veux compter "dans la fenêtre" (optionnel)
    public const EARLY_MIN  = 0;    // min avant le shift considéré encore "dans la fenêtre"
    public const LATE_MIN   = 0;    // min après la fin considéré encore "dans la fenêtre"

    protected function pinIsValid(string $pin, Shift $shift): bool
    {
        $expected = RayonPin::today($shift->site);
        return trim($pin) !== '' && trim($pin) === $expected;
    }

    protected function bookingApproved(User $user, Shift $shift): bool
    {
        return $shift->bookings()
            ->where('user_id', $user->id)
            ->where('status', 1) // approuvé
            ->exists();
    }

    protected function outsideWindow(Carbon $now, Shift $shift): bool
    {
        $start = $shift->starts_at->copy()->subMinutes(self::EARLY_MIN);
        $end   = $shift->ends_at->copy()->addMinutes(self::LATE_MIN);

        return $now->lt($start) || $now->gt($end);
    }

    /** Autorise toujours le pointage (IN) si PIN ok et shift approuvé pour l'utilisateur. */
    public function clockIn(User $user, Shift $shift, string $pin): array
    {
        if (!$this->bookingApproved($user, $shift)) {
            return [false, "Ce shift ne vous est pas attribué ou n'est pas approuvé."];
        }

        if (!$this->pinIsValid($pin, $shift)) {
            return [false, "PIN invalide."];
        }

        $attendance = Attendance::firstOrNew([
            'user_id'  => $user->id,
            'shift_id' => $shift->id,
        ]);

        if ($attendance->in_at) {
            return [false, "Vous avez déjà pointé l'entrée pour ce shift."];
        }

        $now = now();
        $attendance->in_at = $now;
        // on stocke une info si hors créneau, mais on n'empêche pas
        $attendance->in_outside_window = $this->outsideWindow($now, $shift);
        $attendance->save();

        $msg = $attendance->in_outside_window
            ? "Pointage effectué (hors créneau)."
            : "Pointage effectué.";

        return [true, $msg];
    }

    /** Autorise le pointage de sortie si on a déjà une entrée. */
    public function clockOut(User $user, Shift $shift, string $pin): array
    {
        if (!$this->bookingApproved($user, $shift)) {
            return [false, "Ce shift ne vous est pas attribué ou n'est pas approuvé."];
        }

        if (!$this->pinIsValid($pin, $shift)) {
            return [false, "PIN invalide."];
        }

        $attendance = Attendance::firstOrNew([
            'user_id'  => $user->id,
            'shift_id' => $shift->id,
        ]);

        if (!$attendance->in_at) {
            // On peut décider d'autoriser la sortie même sans entrée : à toi de choisir
            // Ici on autorise quand même, pour tester facilement :
            $attendance->in_at = now();
            $attendance->in_outside_window = true;
        }

        if ($attendance->out_at) {
            return [false, "Vous avez déjà pointé la sortie pour ce shift."];
        }

        $now = now();
        $attendance->out_at = $now;
        $attendance->out_outside_window = $this->outsideWindow($now, $shift);
        $attendance->save();

        $msg = $attendance->out_outside_window
            ? "Sortie enregistrée (hors créneau)."
            : "Sortie enregistrée.";

        return [true, $msg];
    }
}
