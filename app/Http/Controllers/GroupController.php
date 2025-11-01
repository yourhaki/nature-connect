<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\User;
use App\NotificationClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GroupController extends Controller
{
    protected $user;
    protected $upcomingActivities;
    public function __construct()
    {
        $this->user = Auth::user();
        $this->upcomingActivities = (new NotificationClass())->getNotification();
    }
    public function index(Request $request)
    {
        $hasGroup = Group::where('user_id', $this->user->id)->first();

        $search = $request->query('search_group');

        $groups = Group::whereNot('user_id', $this->user->id)
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->get();

        $joinedGroupIds = GroupMember::where('user_id', $this->user->id)
            ->where('status', 'accepted')
            ->pluck('group_id')
            ->toArray();

        return view('group.index', [
            'groups' => $groups,
            'hasGroup' => $hasGroup,
            'joinedGroupIds' => $joinedGroupIds,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function createGroup()
    {
        return view('group.create-group', [
            'user' => $this->user,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function registerGroup(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'max_member_count' => 'required|integer',
            'cover_photo' => 'nullable|mimes:jpeg,jpg,png'
        ]);

        $coverImagePath = null;
        if ($request->hasFile('cover_photo')) {
            $coverImagePath = $request->file('cover_photo')->store('group_images', 'public');
        }

        $newGroup = Group::create([
            'user_id' => $validated['user_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'max_member_count' => $validated['max_member_count'],
            'cover_image' => $coverImagePath
        ]);

        return redirect()->route('user.group.own', $newGroup->id)->with('success', 'Group created successfully.');
    }

    public function viewOwnPage(Group $group)
    {
        $activities = Activity::with(['group', 'user'])
            ->where('group_id', $group->id)
            ->where('user_id', $this->user->id)
            ->get();

        return view('group.home-page', [
            'group' => $group,
            'activities' => $activities,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }

    public function createActivityView(Group $group)
    {
        return view('activities.create-activity', [
            'group' => $group,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function createActivity(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'date'          => 'required|date|after_or_equal:today',
            'location'      => 'required|string|max:255',
            'what_to_bring' => 'required|array|min:1',
            'what_to_bring.*' => 'string|max:255',
            'user_id'       => 'required|exists:users,id',
            'group_id'      => 'required|exists:groups,id',
            'cover_photo'   => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'max_volunteer_count' => 'required:integer'
        ]);

        $coverPhotoPath = null;

        if ($request->hasFile('cover_photo')) {
            $coverPhotoPath = $request->file('cover_photo')->store('activity_photos', 'public');
        }

        Activity::create([
            'title'         => $validated['title'],
            'description'   => $validated['description'],
            'start_time'    => $validated['start_time'],
            'end_time'      => $validated['end_time'],
            'date'          => $validated['date'],
            'location'      => $validated['location'],
            'what_to_bring' => json_encode($validated['what_to_bring']),
            'user_id'       => $validated['user_id'],
            'group_id'      => $validated['group_id'],
            'cover_photo'   => $coverPhotoPath,
            'max_volunteer_count' => $validated['max_volunteer_count']
        ]);

        return redirect()->route('user.group.own', $validated['group_id'])->with('success', 'Activity created successfully!');
    }
    public function editActivity(Group $group, Activity $activity)
    {
        return view('activities.edit-activity', [
            'group' => $group,
            'activity' => $activity,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }

    public function updateActivity(Request $request, Group $group, Activity $activity)
    {
        $request->merge([
            'start_time' => substr($request->start_time, 0, 5),
            'end_time' => substr($request->end_time, 0, 5),
        ]);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'date' => 'required|date',
            'max_volunteer_count' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'what_to_bring' => 'nullable|array',
            'what_to_bring.*' => 'nullable|string|max:255',
            'cover_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $activity = Activity::where('group_id', $group->id)->findOrFail($activity->id);

        $activity->title = $validated['title'];
        $activity->description = $validated['description'];
        $activity->start_time = $validated['start_time'];
        $activity->end_time = $validated['end_time'];
        $activity->date = $validated['date'];
        $activity->max_volunteer_count = $validated['max_volunteer_count'];
        $activity->location = $validated['location'];
        $activity->what_to_bring = json_encode($validated['what_to_bring']);

        if ($request->hasFile('cover_photo')) {
            if ($activity->cover_photo && Storage::disk('public')->exists($activity->cover_photo)) {
                Storage::disk('public')->delete($activity->cover_photo);
            }

            $coverPhotoPath = $request->file('cover_photo')->store('activity_photos', 'public');
            $activity->cover_photo = $coverPhotoPath;
        }

        $activity->save();

        return redirect()
            ->route('user.group.own', $group->id)
            ->with('success', 'Activity updated successfully.');
    }

    public function deleteActivity(Group $group, Activity $activity)
    {
        if ($activity->group_id !== $group->id) {
            return redirect()->route('user.group.own.activity', $group->id)
                ->with('error', 'You are not authorized to delete this activity.');
        }

        if ($activity->cover_photo && Storage::disk('public')->exists($activity->cover_photo)) {
            Storage::disk('public')->delete($activity->cover_photo);
        }

        $activity->delete();

        return redirect()->route('user.group.own', $group->id)
            ->with('success', 'Activity deleted successfully.');
    }


    public function changeActivityStatus(Request $request, Activity $activity)
    {
        $request->validate([
            'status' => 'required|in:pending,ongoing,done'
        ]);

        $activity->status = $request->status;
        $activity->save();

        return back()->with('success', 'Activity status updated successfully.');
    }
    public function members(Group $group)
    {
        $members = GroupMember::with(['group', 'user'])
            ->where('group_id', $group->id)
            ->where('status', 'accepted')
            ->get();

        $requesting = GroupMember::with(['group', 'user'])
            ->where('group_id', $group->id)
            ->where('status', 'pending')
            ->get();

        return view('group.members', [
            'group' => $group,
            'members' => $members,
            'requesting' => $requesting,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function joinGroup(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:groups,id',
        ]);

        $group = Group::findOrFail($request->group_id);

        $alreadyMember = GroupMember::where('group_id', $request->group_id)
            ->where('user_id', $this->user->id)
            ->first();

        if ($alreadyMember) {
            return back()->withErrors(['message' => 'You have already requested to join or are a member of this group.']);
        }

        $currentMembersCount = GroupMember::where('group_id', $group->id)
            ->where('status', 'accepted')
            ->count();

        if ($currentMembersCount >= $group->max_member_count) {
            return back()->withErrors(['message' => 'This group has reached its maximum number of members.']);
        }

        GroupMember::create([
            'group_id' => $request->group_id,
            'user_id' => $this->user->id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Join request sent successfully.');
    }

    public function acceptMember(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $user = GroupMember::where('user_id', $request->user_id)->first();
        $user->update(['status' => 'accepted']);

        return redirect()->back();
    }

    public function rejectMember(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $user = GroupMember::where('user_id', $request->user_id)->first();
        $user->delete();

        return redirect()->back();
    }
}
