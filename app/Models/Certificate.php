<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function registeredActivity()
    {
        return $this->belongsTo(ActivityRegistration::class);
    }
}
