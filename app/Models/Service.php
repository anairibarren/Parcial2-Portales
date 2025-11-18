<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'user_id',
    ];

    // Relación con el usuario que ofrece el servicio
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con appointments (si querés usar para agendar turnos)
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }


}