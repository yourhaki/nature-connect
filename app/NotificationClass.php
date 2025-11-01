<?php

namespace App;

use App\Models\Activity;
use App\Models\ActivityRegistration;
use Illuminate\Support\Facades\Auth;

class NotificationClass
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function getNotification()
    {
        $now = now();

        $upcomingActivities = ActivityRegistration::with('activity')
            ->where('user_id', Auth::user()->id)
            ->whereHas('activity', function ($query) use ($now) {
                $query->where(function ($subQuery) use ($now) {
                    $subQuery
                        ->whereDate('date', '>', $now->toDateString())
                        ->orWhere(function ($innerQuery) use ($now) {
                            $innerQuery
                                ->whereDate('date', '=', $now->toDateString())
                                ->whereTime('start_time', '>', $now->toTimeString());
                        });
                });
            })
            ->orderBy(Activity::select('date')->whereColumn('activities.id', 'activity_registrations.activity_id'))
            ->get();

        return $upcomingActivities;
    }
}
