<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Profile</x-slot:pageTitle>
    <section class="px-20 pt-20 flex items-start gap-10">

        <article class="w-[50dvw] space-y-5 ">
            <div class="flex flex-col gap-4 items-center">
                <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('./assets/image-placeholder.png') }}" alt="Profile Picture" class="object-cover rounded-full w-32 h-32 border-2 border-green-300">
                <p class="text-sm"><strong>ID: </strong>{{ $user->id }}</p>
            </div>

            <div class="p-6 rounded-lg border border-black/30 flex items-start flex-col gap-2 w-full">
                <p class="text-sm"><strong>Full Name: </strong>{{ $user->first_name }} {{ $user->last_name }}</p>
                <p class="text-sm"><strong>Email Address: </strong>{{ $user->email }}</p>
                <p class="text-sm"><strong>Birthdate: </strong>{{ \Carbon\Carbon::parse($user->birthdate)->format('F j, Y') }}</p>
                <p class="text-sm capitalize"><strong>Gender: </strong>{{ $user->gender }}</p>
            </div>
            <a href="{{ route('user.profile.edit',  $user->id) }}"><x-button title="Edit Profile"/></a>
        </article>

        <div class="max-h-[70dvh] flex flex-col items-start gap-4 p-6 rounded-lg border border-black/30 overflow-hidden overflow-y-auto w-full">
            <article class="w-full flex flex-col gap-2 items-start">
                <x-button title="Certificates Acquired"/>
                <a href="{{ route('user.certificates') }}" class="font-semibold text-sm hover:underline">Show more</a>
            </article>
            <div class="w-full grid grid-cols-2 gap-5">
                @if (!$certificates->isEmpty())
                    @foreach ($certificates as $certificate)
                        <article class="border border-black/20 bg-white rounded-lg p-3 space-y-2">
                            <h1 class="text-lg font-black text-green-400 text-center">{{ $certificate->registeredActivity->activity->title }}</h1>
                            <p class="text-sm whitepsace-none break-words"><strong>Located At: </strong>{{ $certificate->registeredActivity->activity->location }}</p>
                            <p class="text-sm"><strong>Date Accomplished: </strong>{{ \Carbon\Carbon::parse($certificate->created_at)->format('F j, Y') }}</p>
                        </article>
                    @endforeach
                @else
                    <h1 class="text-sm font-bold tracking-wide text-red-700 tex-center">No certificates yet.</h1>
                @endif
            </div>
        </div>

        <div class="max-h-[70dvh] flex flex-col items-start gap-4 p-6 rounded-lg border border-black/30 overflow-hidden overflow-y-auto w-full">
            <article class="w-full flex flex-col gap-2 items-start">
                <x-button title="Activities Registered"/>
                <a href="{{ route('user.activities') }}" class="font-semibold text-sm hover:underline">Show more</a>
            </article>

            <div class="grid grid-cols-2 w-full gap-5">
                @if (!$registeredActivities->isEmpty())
                    @foreach ($registeredActivities as $registered)
                        <x-activity-bar title="{{ $registered->activity->title }}" date="{{ $registered->activity->date }}"/>
                    @endforeach
                @else
                    <h1 class="text-sm font-bold text-red-600 tracking-wide">No Registered Activities.</h1>
                @endif
            </div>
        </div>
    </section>
    <x-back-dashboard/>
</x-user-layout>