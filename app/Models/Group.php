<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
    public function member()
    {
        return $this->has(GroupMember::class);
    }
}
