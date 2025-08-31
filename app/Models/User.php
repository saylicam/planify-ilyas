<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        // Profil étendu
        'avatar_path',
        'locale',
        'timezone',
        'notify_mail',
        'notify_inapp',
        'pin_hash',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'pin_hash',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'notify_mail'       => 'boolean',
            'notify_inapp'      => 'boolean',
        ];
    }

    /**
     * Donne automatiquement le rôle "Employe" aux nouveaux utilisateurs
     * (si aucun rôle n'a été explicitement attribué).
     */
    protected static function booted()
    {
        static::created(function (User $user) {
            if (method_exists($user, 'assignRole') && $user->roles()->count() === 0) {
                $user->assignRole('Employe');
            }
        });
    }

    /** Demandes de shifts faites par cet utilisateur */
    public function shiftClaims()
    {
        return $this->hasMany(\App\Models\ShiftClaim::class);
    }

    /** URL publique de l'avatar (ou badge par défaut) */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar_path) {
            return asset('storage/'.$this->avatar_path);
        }

        $initial = strtoupper(mb_substr($this->name ?? 'U', 0, 1));
        $bg = '10B981'; // emerald-600
        $svg = urlencode("<svg xmlns='http://www.w3.org/2000/svg' width='80' height='80'><rect width='100%' height='100%' fill='#$bg'/><text x='50%' y='55%' dominant-baseline='middle' text-anchor='middle' font-size='36' fill='white' font-family='Arial'>$initial</text></svg>");
        return "data:image/svg+xml,$svg";
    }
}

