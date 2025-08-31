<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Support\RayonPin; // <-- important

class Site extends Model
{
    use HasFactory;

    // ajoute 'secret' si tu l'as en base (tu as une migration add_secret_to_sites_table.php)
    protected $fillable = ['name', 'secret'];

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }

    /** PIN du jour (6 chiffres) pour ce site */
    public function pinToday(): string
    {
        return RayonPin::today($this); // génère via ton Support\RayonPin
    }
}
