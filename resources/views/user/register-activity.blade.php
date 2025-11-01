<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Activity</x-slot:pageTitle>
    @if($errors->has('message'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mx-auto text-sm font-medium text-center mt-10 w-fit">
            {{ $errors->first('message') }}
        </div>
    @endif

    <section class="mt-10 h-[81.7dvh] p-5 flex items-start justify-between gap-10">
        <article class="w-fit space-y-5">
            <img src="{{ $activity->cover_photo ? asset('storage/' . $activity->cover_photo ) : asset('./assets/image-placeholder.png') }}" alt="" class="rounded-xl w-[30dvw] h-64 object-cover shadow-lg">
            <p class="text-lg italic w-[30dvw] text-justify leading-7 text-green-400"> {{ $activity->description }} </p>
        </article>

        <div class="w-full space-y-6">
            <article class="flex flex-col items-start border-2 border-green-400 rounded-t-2xl">
                <x-button title="{{ $activity->title }}" className="!text-3xl !rounded-none !rounded-t-xl"/>
                <div class="py-5 px-2 flex flex-col gap-2">
                    <p class="text-lg"><strong>Location: </strong>{{ $activity->location }}</p>
                    <p class="text-lg"><strong>Duration: </strong>{{ \Carbon\Carbon::createFromFormat('H:i:s', $activity->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::createFromFormat('H:i:s', $activity->end_time)->format('g:i A') }}</p>
                    <p class="text-lg"><strong>Date: </strong>{{ \Carbon\Carbon::parse($activity->date)->format('F j, Y') }}</p>
                </div>
            </article>

            <article class="flex flex-col items-start pb-5 border-2 border-green-400 rounded-t-2xl">
                <x-button title="What to bring?" className="!text-3xl !rounded-none !rounded-t-xl"/>
                <div class="py-5 px-2 flex flex-col gap-2">
                    <ul class="list-disc list-inside text-base ml-5">
                        @foreach (json_decode($activity->what_to_bring) as $item)
                            <li class="text-xl font-bold !text-green-400">{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <p class="text-green-400 text-center w-full text-sm italic">Note: Bring your own things and you may use it during or after the activity.</p>
            </article>
        </div>

        @php
            $now = \Carbon\Carbon::now();
            $startDateTime = \Carbon\Carbon::parse($activity->date . ' ' . $activity->start_time);
            $endDateTime = \Carbon\Carbon::parse($activity->date . ' ' . $activity->end_time);

            $disableRegistration = false;
            $status = 'Not started';

            if ($now->lt($startDateTime)) {
                $status = 'Not started';
                $disableRegistration = false;
            } elseif ($now->between($startDateTime, $endDateTime)) {
                $status = 'Ongoing';
                $disableRegistration = true;
            } else {
                $status = 'Done';
                $disableRegistration = true;
            }

            $currentVolunteers = $activity->activityRegistration->count();
            $maxVolunteer = $activity->max_volunteer_count;
            $isFull = $currentVolunteers >= $maxVolunteer;

            if ($isFull) $disableRegistration = true;

            $buttonTitle = $isFull ? 'Volunteer Limit Reached' : ($disableRegistration ? 'Registration Closed' : 'Register Now');
        @endphp

        <article class="w-full flex items-center flex-col gap-5">
            <h1 class="text-3xl font-bold tracking-tight underline text-green-400 uppercase">Registration</h1>
            <form action="{{ route('user.activity.register') }}" class="w-full px-5 space-y-5" method="POST">
                @csrf
                <div class="flex items-center gap-x-3">
                    <x-input-text title="First Name" name="firstName" value="{{ $user->first_name }}" placeholder="Enter your first name."/>
                    <x-input-text title="Last Name" name="lastName" value="{{ $user->last_name }}" placeholder="Enter your last name."/>
                </div>
                <x-input-text title="Email Address" name="email" value="{{ $user->email }}" placeholder="Enter your email address."/>
                <x-input-text title="Contact Number" name="contactNumber" placeholder="Enter your phone number."/>
                <input type="hidden" name="user_id" value="{{ $user->id }}">
                <input type="hidden" name="activity_id" value="{{ $activity->id }}">
                <h1 class="text-3xl font-bold tracking-tight underline text-green-400 text-center uppercase">In case of emergency</h1>
                <x-input-text title="Full Name" name="emergency_full_name" placeholder="Enter your guardian/parent full name."/>
                <x-input-text title="Email Address" name="emergency_email" placeholder="Enter your guardian/parent email address."/>
                <x-button title="{{ $buttonTitle }}" :disabled="$disableRegistration"/>
            </form>
        </article>
        <x-back-button title="Back to Activities"/>
    </section>
</x-user-layout>