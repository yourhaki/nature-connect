<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityRegistration extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
    public function certificate()
    {
        return $this->hasMany(Certificate::class);
    }
    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }
}
