<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
       protected $primaryKey = 'id_projet';
    protected $fillable = [
        'titreprojet', 'datedebut', 'date_fin', 'duree', 'etatprojet', 'cmp_id', 'surveillant_id', 'id_entreprise'
    ];


    public function cmp() {
    return $this->belongsTo(Cmp::class);
}

public function entreprise() {
    return $this->belongsTo(Entreprise::class, 'id_entreprise');
}

}
