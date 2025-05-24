<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

 class Entreprise extends Model
{
    protected $primaryKey = 'id_entreprise';

    protected $fillable = ['nom_entreprise', 'nom_entrepreneur'];

    public function projets()
    {
        return $this->hasMany(Projet::class, 'id_entreprise');
    }
}
