<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Technician extends Model
{
    protected $fillable = ['name', 'specialization'];

    public function tickets()
    {
        return $this->hasMany(SupportTicket::class);
    }
}
