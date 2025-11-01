<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityRegistration;
use App\Models\Certificate;
use App\Models\User;
use App\NotificationClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    protected $user;
    protected $upcomingActivities;
    public function __construct()
    {
        $this->user = Auth::user();
        $this->upcomingActivities = (new NotificationClass())->getNotification();
    }
    public function index()
    {
        $registeredActivities = ActivityRegistration::with('activity')
            ->where('user_id', $this->user->id)
            ->get();

        $certificates = Certificate::where('user_id', $this->user->id)
            ->whereNotNull('proof')
            ->limit(4)
            ->get();

        return view('user.profile', [
            'user' => $this->user,
            'registeredActivities' => $registeredActivities,
            'certificates' => $certificates,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function editProfile(User $user)
    {
        return view('user.edit-profile', [
            'user' => $user,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }

    public function updateProfile(User $user, Request $request)
    {
        $validated = $request->validate([
            'firstName'         => 'required|string|max:255',
            'lastName'          => 'required|string|max:255',
            'birthdate'         => 'required|date',
            'gender'            => 'required|in:male,female',
            'email'             => 'required|email|unique:users,email,' . $user->id,
            'password'          => 'nullable|string|min:6|required_with:confirmPassword|same:confirmPassword',
            'confirmPassword'   => 'nullable|string|min:6',
            'profile_picture'   => 'nullable|mimes:jpeg,jpg,png',
        ]);

        $user->first_name = $validated['firstName'];
        $user->last_name = $validated['lastName'];
        $user->birthdate = $validated['birthdate'];
        $user->gender = $validated['gender'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('profile_picture')) {

            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $path;
        }

        $user->save();

        return redirect()->route('user.profile')->with('success', 'Profile updated successfully!');
    }
}
