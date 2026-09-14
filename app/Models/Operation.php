<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'produit',
        'quantite',
        'montant',
        'date_operation',
        'source',
        'statut_ia',
    ];

    protected function casts(): array
    {
        return [
            'date_operation' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeVentes($query)
    {
        return $query->where('type', 'vente');
    }

    public function scopeDepenses($query)
    {
        return $query->where('type', 'depense');
    }

    public function scopeDuJour($query)
    {
        return $query->whereDate('date_operation', today());
    }

    public function scopeDeLaSemaine($query)
    {
        return $query->whereBetween('date_operation', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeDuMois($query)
    {
        return $query->whereMonth('date_operation', now()->month)
                     ->whereYear('date_operation', now()->year);
    }

    public function scopeConfirmees($query)
    {
        return $query->where(function ($q) {
            $q->where('source', 'manuel')->orWhere('statut_ia', 'confirme');
        });
    }
}