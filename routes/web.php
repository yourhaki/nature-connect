<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserGroupController;
use App\Models\Activity;
use App\Models\Feedback;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

Route::get('/', function (Request $request) {
    $activities = Activity::get();
    $searchTerm = $request->input('search_activity_location');

    $activities = Activity::when($searchTerm, function ($query, $searchTerm) {
        return $query->where('title', 'like', '%' . $searchTerm . '%')
            ->orWhere('location', 'like', '%' . $searchTerm . '%');
    })->get();

    $feedbacks = Feedback::limit(3)->latest()->get();

    return view('welcome', [
        'activities' => $activities,
        'feedbacks' => $feedbacks
    ]);
});

/* Authentication Routes */
Route::view('/about', 'about')->name('landing.about');
Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/register', [AuthController::class, 'register'])->name('auth.register');

Route::post('/auth/login', [AuthController::class, 'authenticateUser'])->name('verify.login');
Route::post('/auth/register', [AuthController::class, 'registerUser'])->name('verify.register');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

/* Reset Password via Email */
Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    return $status === Password::ResetLinkSent
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->middleware('guest')->name('password.email');

Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', ['token' => $token]);
})->middleware('guest')->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function (User $user, string $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();

            event(new PasswordReset($user));
        }
    );

    return $status === Password::PasswordReset
        ? redirect()->route('auth.login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->middleware('guest')->name('password.update');


/* Authenticated Routes (Users) */
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('user.profile');
    Route::get('/profile/{user}/edit', [ProfileController::class, 'editProfile'])->name('user.profile.edit');
    Route::put('/profile/{user}/update', [ProfileController::class, 'updateProfile'])->name('user.profile.update');

    /* Non-Owner Page */
    Route::get('/calendar', [CalendarController::class, 'index'])->name('user.calendar');
    Route::get('/group', [GroupController::class, 'index'])->name('user.group');
    Route::get('/group/create', [GroupController::class, 'createGroup'])->name('user.group.create');
    Route::post('/group/register', [GroupController::class, 'registerGroup'])->name('user.group.register');
    Route::post('/group/join', [GroupController::class, 'joinGroup'])->name('user.group.join');
    Route::post('/group/accept', [GroupController::class, 'acceptMember'])->name('user.group.accept');
    Route::delete('/group/reject', [GroupController::class, 'rejectMember'])->name('user.group.reject');

    /* User Groups */
    Route::get('/group/user/{group}', [UserGroupController::class, 'home'])->name('group.user.home');
    Route::get('/group/user/{group}/members', [UserGroupController::class, 'members'])->name('group.user.member');

    /* Feedbacks */
    Route::get('/activity/{activity}/feedback', [FeedbackController::class, 'feedback'])->name('user.activity.feedback');
    Route::post('/activity/feedback/submit', [FeedbackController::class, 'submitFeedback'])->name('user.activity.feedback.submit');

    /* Owner Page */
    Route::get('/group/{group}', [GroupController::class, 'viewOwnPage'])->name('user.group.own');
    Route::get('/group/{group}/activity', [GroupController::class, 'createActivityView'])->name('user.group.own.activity');
    Route::post('/group/activity/create', [GroupController::class, 'createActivity'])->name('user.group.own.activity.create');
    Route::get('/group/{group}/activity/{activity}/edit', [GroupController::class, 'editActivity'])->name('user.group.own.activity.edit');
    Route::put('/group/{group}/activity/{activity}/update', [GroupController::class, 'updateActivity'])->name('user.group.own.activity.update');
    Route::delete('/group/{group}/activity/{activity}/delete', [GroupController::class, 'deleteActivity'])->name('user.group.own.activity.delete');
    Route::patch('/group/activity/status/{activity}', [GroupController::class, 'changeActivityStatus'])->name('user.group.own.activity.status.update');

    Route::get('/group/{group}/members', [GroupController::class, 'members'])->name('user.group.own.members');

    Route::get('/activities', [ActivityController::class, 'index'])->name('user.activities');
    Route::get('/activities/{activity}', [ActivityController::class, 'activity'])->name('user.activity');
    Route::post('/activities/create', [ActivityController::class, 'registerActivity'])->name('user.activity.register');

    Route::get('/activities/tracker/{activity}', [ActivityController::class, 'tracker'])->name('user.activity.track');
    Route::post('/activities/tracker/timein', [ActivityController::class, 'trackerTimeIn'])->name('user.activity.track.timein');
    Route::post('/activities/tracker/proof', [ActivityController::class, 'trackerProof'])->name('user.activity.tracker.proof');

    Route::get('/certificates', [CertificateController::class, 'index'])->name('user.certificates');
    Route::get('/certificates/{certificate}/certificate', [CertificateController::class, 'viewCertificate'])->name('user.certificates.certificate');
    Route::get('/certificates/{certificate}/certificate/download', [CertificateController::class, 'downloadCertificate'])->name('user.certificates.certificate.download');

    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
});
