<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    /**
     * Liste de l'équipe + stats (lecture pour tous les utilisateurs connectés).
     */
    public function __invoke(Request $request)
    {
        // Période: week | month
        $view = $request->get('view', 'week');

        if ($view === 'month') {
            $month = Carbon::parse($request->get('start', now()))->startOfMonth();
            $start = $month->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
            $end   = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);
        } else {
            $start = Carbon::parse($request->get('start', now()))->startOfWeek(Carbon::MONDAY);
            $end   = $start->copy()->endOfWeek(Carbon::SUNDAY);
            $month = null;
        }

        // Bookings approuvées de la période avec user+shift
        $approved = Booking::with(['user','shift'])
            ->where('status', 1)
            ->whereHas('shift', fn($q) => $q->whereBetween('starts_at', [$start, $end]))
            ->get();

        // Stats groupées par user_id
        $stats = $approved->groupBy('user_id')->map(function ($items) {
            $hours = $items->sum(function ($b) {
                if (!$b->shift) return 0;
                return $b->shift->starts_at->diffInMinutes($b->shift->ends_at) / 60;
            });
            return [
                'hours' => round($hours, 1),
                'count' => $items->count(),
            ];
        });

        // Liste users + role + stats
        $users = User::with('roles')
            ->orderBy('name')
            ->get()
            ->map(function ($u) use ($stats) {
                $u->stat_hours = $stats[$u->id]['hours'] ?? 0;
                $u->stat_count = $stats[$u->id]['count'] ?? 0;
                $u->role_name  = $u->getRoleNames()->first() ?? '—';
                return $u;
            });

        // Navigation
        if ($view === 'month') {
            $prevStart = $month->copy()->subMonth()->startOfMonth()->toDateString();
            $nextStart = $month->copy()->addMonth()->startOfMonth()->toDateString();
        } else {
            $prevStart = $start->copy()->subWeek()->toDateString();
            $nextStart = $start->copy()->addWeek()->toDateString();
        }

        return view('team.index', compact(
            'users', 'view', 'start', 'end', 'month', 'prevStart', 'nextStart'
        ));
    }

    /**
     * POST /team/{user}/role — réservé Manager|Admin (protégé par les routes).
     */
    public function setRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => 'required|in:Admin,Manager,Employe,Etudiant,Flexijob',
        ]);

        // Empêcher de retirer le dernier Admin
        if ($user->id === auth()->id()
            && $data['role'] !== 'Admin'
            && User::role('Admin')->count() <= 1) {
            return back()->with('error', "Tu es le seul Admin — impossible d'enlever ce rôle.");
        }

        $user->syncRoles([$data['role']]);

        return back()->with('success', "Rôle de {$user->name} mis à jour en {$data['role']}.");
    }
}

