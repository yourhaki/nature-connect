<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Group;
use App\Models\GroupMember;
use App\NotificationClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserGroupController extends Controller
{
    protected $user;
    protected $upcomingActivities;
    public function __construct()
    {
        $this->user = Auth::user();
        $this->upcomingActivities = (new NotificationClass())->getNotification();
    }
    public function home(Request $request, Group $group)
    {
        $search = $request->input('search');

        $activities = Activity::with('group')
            ->where('group_id', $group->id)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                        ->orWhere('location', 'LIKE', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('group.member.home', [
            'activities' => $activities,
            'group' => $group,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function members(Group $group)
    {
        $members = GroupMember::with('user')
            ->where('group_id', $group->id)
            ->get();

        return view('group.member.members', [
            'group' => $group,
            'members' => $members,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
}
