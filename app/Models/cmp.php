<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cmp extends Model
{
    protected $fillable = [
        'nom_cmp',
        'localisation',
        'responsable',
    ];
    
    public function user()
    {
        return $this->hasOne(\App\Models\User::class, 'cmp_id');
    }
    public function projets()
    {
        return $this->hasMany(Projet::class, 'cmp_id');
    }

}
