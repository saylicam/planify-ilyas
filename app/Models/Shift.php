<?php

namespace App\Models;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'role',
        'starts_at',
        'ends_at',
        'capacity',
        'status', // draft | published
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
    ];

    /* --------------------------------
     | Relations
     |---------------------------------*/

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    /** Toutes les réservations (bookings), quel que soit le statut */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /** Bookings approuvés (status = 1) */
    public function approvedBookings()
    {
        return $this->hasMany(Booking::class)->where('status', 1);
    }

    /** Demandes (pending/approved/rejected) */
    public function claims()
    {
        return $this->hasMany(ShiftClaim::class);
    }

    /**
     * Utilisateurs assignés via bookings APPROUVÉS.
     * (si tu veux “tous les réservés” sans filtre, retire le wherePivot)
     */
    public function assignedUsers()
    {
        return $this->belongsToMany(User::class, 'bookings')
            ->withTimestamps()
            ->withPivot(['status'])
            ->wherePivot('status', 1);
    }

    /* --------------------------------
     | Helpers métier
     |---------------------------------*/

    /** Durée en heures entières (arrondi inférieur) */
    public function hours(): int
    {
        if (!$this->starts_at || !$this->ends_at) return 0;
        return Carbon::parse($this->starts_at)->diffInHours(Carbon::parse($this->ends_at));
    }

    /** Durée en minutes */
    public function minutes(): int
    {
        if (!$this->starts_at || !$this->ends_at) return 0;
        return Carbon::parse($this->starts_at)->diffInMinutes(Carbon::parse($this->ends_at));
    }

    /** Capacité restante (en fonction des bookings approuvés) */
    public function capacityLeft(): int
    {
        $cap = max(1, (int) ($this->capacity ?? 1));
        $approved = $this->approvedBookings()->count();
        return max(0, $cap - $approved);
    }

    /** Est-ce que ce shift est complet (plus de place) ? */
    public function isFull(): bool
    {
        return $this->capacityLeft() <= 0;
    }

    /** Est-ce que l'utilisateur donné est assigné (booking approuvé) ? */
    public function isAssignedTo(User $user): bool
    {
        return $this->approvedBookings()->where('user_id', $user->id)->exists();
    }

    /** Retourne la liste des noms des utilisateurs approuvés (pour affichage) */
    public function approvedUserNames(): string
    {
        // évite N+1 : si tu utilises souvent, pense à eager load 'approvedBookings.user'
        return $this->approvedBookings()->with('user')
            ->get()
            ->pluck('user.name')
            ->filter()
            ->join(', ');
    }

    /* --------------------------------
     | Scopes utiles
     |---------------------------------*/

    /** Shifts publiés (visibles au marché) */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /** Entre deux datetimes (inclusif) */
    public function scopeBetween($query, $start, $end)
    {
        return $query->whereBetween('starts_at', [$start, $end]);
    }

    /** Shifts à partir de maintenant */
    public function scopeFromNow($query)
    {
        return $query->where('starts_at', '>=', now());
    }
}
