<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable
{
        use HasRoles;
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'cmp_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
 public function cmp() {
    return $this->belongsTo(Cmp::class);
}
public function surveillant()
{
    return $this->hasOne(Surveillant::class);
}

}
