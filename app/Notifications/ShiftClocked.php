<?php

namespace App\Notifications;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
// use Illuminate\Contracts\Queue\ShouldQueue; // décommente si tu veux la queue

class ShiftClocked extends Notification // implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public User $employee,
        public Shift $shift,
        public string $direction, // 'in' | 'out'
        public \Carbon\Carbon $when,
        public ?int $deltaMinutes = null // + = retard, - = avance, null = n/a
    ) {}

    public function via($notifiable): array
    {
        // Mail (si configuré) + enregistrement base pour l'UI
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $site   = $this->shift->site?->name ?? '—';
        $role   = $this->shift->role ?? '—';
        $start  = $this->shift->starts_at?->format('d/m/Y H:i');
        $end    = $this->shift->ends_at?->format('H:i');
        $dirTxt = $this->direction === 'in' ? "Pointage d’entrée" : "Pointage de sortie";

        $deltaTxt = '';
        if (is_int($this->deltaMinutes)) {
            if ($this->deltaMinutes > 0) $deltaTxt = " (+{$this->deltaMinutes} min)";
            if ($this->deltaMinutes < 0) $deltaTxt = " ({$this->deltaMinutes} min)";
        }

        return (new MailMessage)
            ->subject("{$dirTxt} — {$this->employee->name}")
            ->greeting('Bonjour')
            ->line("{$this->employee->name} vient d’effectuer un **{$dirTxt}**{$deltaTxt}.")
            ->line("Shift : {$role} — Site : {$site}")
            ->line("Plage prévue : {$start} → {$end}")
            ->line("Horodatage réel : ".$this->when->format('d/m/Y H:i:s'))
            ->action('Voir le planning', route('planning'))
            ->line('— Planify');
    }

    // Pour le canal "database", Laravel lit toArray() (ou toDatabase()).
    public function toArray($notifiable): array
    {
        return [
            'employee_id'   => $this->employee->id,
            'employee_name' => $this->employee->name,
            'shift_id'      => $this->shift->id,
            'site'          => $this->shift->site?->name,
            'role'          => $this->shift->role,
            'direction'     => $this->direction,        // 'in' | 'out'
            'at'            => $this->when->toIso8601String(),
            'delta_minutes' => $this->deltaMinutes,      // +retard / -avance
        ];
    }
}
